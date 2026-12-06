<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsappCycleService
{
    public function run(?Carbon $now = null): array
    {
        if (1 !== (int) config("web.whatsapp_cycle.enabled", 0)) {
            return ["slots" => 0, "sent" => 0, "note" => "cycle disabled"];
        }

        $wbbox = new WbboxService();
        if (!$wbbox->isConfigured()) {
            return ["slots" => 0, "sent" => 0, "note" => "wbbox not configured"];
        }

        $tz = (string) config("web.whatsapp_cycle.timezone", "Asia/Kolkata");
        $now = ($now ? $now->copy() : Carbon::now())->setTimezone($tz);
        $current = $now->format("H:i");

        $due = array_values(array_filter($this->schedule(), fn($slot) => $this->slotTime($slot) === $current));
        if ([] === $due) {
            return ["slots" => 0, "sent" => 0];
        }

        $media = trim((string) config("web.cron.whatsapp.media_url", ""));
        $sent = 0;
        foreach ($due as $slot) {
            try {
                $sent += $this->sendSlot($slot, $now, $wbbox, $media);
            } catch (Throwable $e) {
                Log::warning("whatsapp cycle slot failed", ["slot" => ($slot["day"] ?? "?") . ":" . ($slot["time"] ?? "?"), "error" => $e->getMessage()]);
            }
        }

        return ["slots" => count($due), "sent" => $sent];
    }

    public function schedule(): array
    {
        $pid = (string) config("web.whatsapp.remarketing_phone_id", "");
        $media = (string) config("web.whatsapp.remarketing_media", "");
        $template = "remarketing_cycle_msg";
        $params = ["name", "application_no", "applied_date", "amount"];

        $slots = [
            [1, "10:00"],
            [1, "17:00"],
            [2, "13:00"],
            [2, "21:00"],
            [3, "09:30"],
            [4, "14:00"],
            [5, "18:00"],
            [7, "12:30"],
            [10, "08:30"],
        ];

        $out = [];
        foreach ($slots as [$day, $time]) {
            $out[] = [
                "day" => $day,
                "time" => $time,
                "template" => $template,
                "params" => $params,
                "media" => $media,
                "phone_number_id" => $pid,
            ];
        }

        return $out;
    }

    private function slotTime(array $slot): string
    {
        $time = trim((string) ($slot["time"] ?? ""));
        if (1 !== preg_match("/^([01]?\d|2[0-3]):([0-5]\d)$/", $time, $m)) {
            return "";
        }

        return sprintf("%02d:%02d", (int) $m[1], (int) $m[2]);
    }

    private function sendSlot(array $slot, Carbon $now, WbboxService $wbbox, string $media): int
    {
        $day = (int) $slot["day"];
        $slotKey = "cycle:" . $day . ":" . $slot["time"];
        $sent = 0;

        $media_url = "" !== (string) ($slot["media"] ?? "") ? (string) $slot["media"] : $media;
        $pid = (string) ($slot["phone_number_id"] ?? "");

        $audience = $this->audience($day, $now);
        $eligible = count($audience);
        $customerAttempted = 0;
        $customerSent = 0;
        $testAttempted = 0;
        $testSent = 0;

        foreach ($audience as $row) {
            if ($this->alreadySent((int) $row->app_id, $slotKey)) {
                continue;
            }
            ++$customerAttempted;
            $params = $this->resolveParams($slot["params"], $this->values($row));
            [$ok] = $wbbox->sendTemplate((string) $row->phone, $slot["template"], "en", $media_url, $params, $slotKey . ":" . $row->application_no, (int) config("web.whatsapp.timeout_seconds", 8), $pid);
            if ($ok) {
                $this->record((int) $row->app_id, $slotKey, (string) $row->phone);
                ++$sent;
                ++$customerSent;
            }
        }

        foreach ($this->testNumbers() as $number) {
            $event = "ct:" . $number . ":" . $slot["template"];
            if ($this->alreadySent(0, $event)) {
                continue;
            }
            ++$testAttempted;
            $params = $this->resolveParams($slot["params"], $this->sampleValues($now));
            [$ok] = $wbbox->sendTemplate($number, $slot["template"], "en", $media_url, $params, "cycletest:" . $slot["template"], (int) config("web.whatsapp.timeout_seconds", 8), $pid);
            if ($ok) {
                $this->record(0, $event, $number);
                ++$sent;
                ++$testSent;
            }
        }

        $this->logSlot($slot, $day, $now, $eligible, $customerAttempted, $customerSent, $testAttempted, $testSent);

        return $sent;
    }

    private function logSlot(array $slot, int $day, Carbon $now, int $eligible, int $customerAttempted, int $customerSent, int $testAttempted, int $testSent): void
    {
        $response = "day=" . $day
            . " time=" . ($slot["time"] ?? "")
            . " template=" . ($slot["template"] ?? "")
            . " | customers: eligible " . $eligible . ", sent " . $customerSent . "/" . $customerAttempted
            . " | tests: sent " . $testSent . "/" . $testAttempted;

        try {
            DB::table("remarketing_log")->insert([
                "rec_date" => now(),
                "cron_type" => "whatsapp",
                "cronname" => "cycle-" . $day . "-" . ($slot["time"] ?? ""),
                "msgcount" => $customerSent + $testSent,
                "msgresponse" => $response,
            ]);
        } catch (Throwable $e) {
            Log::warning("whatsapp cycle log failed", ["error" => $e->getMessage()]);
        }
    }

    private function audience(int $day, Carbon $now)
    {
        $target = $now->copy()->subDays($day)->toDateString();

        $rows = DB::table("loan_applications as la")
            ->join("users as u", "u.id", "=", "la.user_id")
            ->leftJoin("loan_types as lt", "lt.id", "=", "la.loan_type_id")
            ->where("la.payment_status", 0)
            ->whereNotIn("la.status", [4, 6])
            ->where("u.status", 1)
            ->where("u.role", 2)
            ->whereNull("u.deleted_at")
            ->whereDate("la.applied_at", $target)
            ->select([
                "la.id as app_id",
                "la.application_no",
                "la.eligible_amount",
                "la.applied_at",
                "lt.label as loan_type",
                "u.name",
                "u.phone",
            ])
            ->orderBy("la.id")
            ->get();

        $unique = [];
        foreach ($rows as $row) {
            $phone = preg_replace("/\D/", "", (string) $row->phone);
            if (10 !== strlen($phone) || isset($unique[$phone])) {
                continue;
            }
            $row->phone = $phone;
            $unique[$phone] = $row;
        }

        return array_values($unique);
    }

    private function testNumbers(): array
    {
        $numbers = [];
        foreach ((array) config("web.whatsapp_cycle.test_numbers", []) as $number) {
            $clean = preg_replace("/\D/", "", (string) $number);
            if (10 === strlen($clean)) {
                $numbers[$clean] = true;
            }
        }

        return array_keys($numbers);
    }

    private function resolveParams(array $tokens, array $values): array
    {
        $params = [];
        foreach ($tokens as $token) {
            if (0 === strpos($token, "text:")) {
                $params[] = substr($token, 5);
                continue;
            }
            $params[] = (string) ($values[$token] ?? "-");
        }

        return $params;
    }

    private function values(object $row): array
    {
        $amount = (float) ($row->eligible_amount ?? 0);
        if ($amount <= 0) {
            $amount = (float) config("web.whatsapp_cycle.default_eligible_amount", 500000);
        }
        $loan_type = (string) ($row->loan_type ?? "");

        return [
            "name" => !empty($row->name) ? ucwords((string) $row->name) : "Customer",
            "application_no" => (string) $row->application_no,
            "amount" => "\u{20B9}" . $this->indianFormat((int) round($amount)),
            "amount_plain" => $this->indianFormat((int) round($amount)),
            "applied_date" => !empty($row->applied_at) ? date("d M Y", strtotime((string) $row->applied_at)) : date("d M Y"),
            "loan_type" => "" !== $loan_type ? trim(preg_replace("/\s+loan$/i", "", $loan_type) ?? $loan_type) : "Personal",
        ];
    }

    private function sampleValues(Carbon $now): array
    {
        $amount = (float) config("web.whatsapp_cycle.default_eligible_amount", 500000);

        return [
            "name" => "Flubbi Test",
            "application_no" => "LN-SAMPLE",
            "amount" => "\u{20B9}" . $this->indianFormat((int) round($amount)),
            "amount_plain" => $this->indianFormat((int) round($amount)),
            "applied_date" => $now->format("d M Y"),
            "loan_type" => "Personal",
        ];
    }

    private function indianFormat(int $amount): string
    {
        $digits = (string) $amount;
        if (strlen($digits) <= 3) {
            return $digits;
        }

        $last = substr($digits, -3);
        $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", substr($digits, 0, -3));

        return $rest . "," . $last;
    }

    private function alreadySent(int $application_id, string $event): bool
    {
        return DB::table("wa_reminders")
            ->where("loan_application_id", $application_id)
            ->where("event", $event)
            ->exists();
    }

    private function record(int $application_id, string $event, string $phone): void
    {
        try {
            DB::table("wa_reminders")->insert([
                "loan_application_id" => $application_id,
                "event" => $event,
                "phone" => $phone,
                "sent_at" => now(),
            ]);
        } catch (Throwable $e) {
            Log::info("wa cycle already recorded", ["application_id" => $application_id, "event" => $event]);
        }
    }
}
