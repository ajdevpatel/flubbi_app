<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("support_ticket_history", function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("support_ticket_id");
            $table->string("status", 50);
            $table->text("remarks")->nullable();
            $table->unsignedBigInteger("changed_by")->nullable();
            $table->timestamp("created_at")->nullable();

            $table->index("support_ticket_id");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("support_ticket_history");
    }
};
