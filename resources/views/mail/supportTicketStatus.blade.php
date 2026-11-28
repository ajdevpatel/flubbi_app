<p style="margin:0 0 0.6rem 0;font-size:1rem;font-weight:600;">Hi {{ $name }},</p>

<p style="margin:0 0 0.8rem 0;">The status of your support ticket has been updated.</p>

<table border="0" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:0.9rem;margin:0 0 0.8rem 0;">
    <tr>
        <td style="color:#666666;padding-left:0;">Ticket number</td>
        <td><b>{{ $ticket_no }}</b></td>
    </tr>
    @if ('' !== $reason)
        <tr>
            <td style="color:#666666;padding-left:0;">Reason</td>
            <td>{{ $reason }}</td>
        </tr>
    @endif
    <tr>
        <td style="color:#666666;padding-left:0;">Status</td>
        <td><b>{{ $status_label }}</b></td>
    </tr>
</table>

@if ('' !== $remarks)
    <p style="margin:0 0 0.3rem 0;font-weight:600;">Our reply</p>
    <p style="margin:0 0 0.8rem 0;padding:10px 14px;background-color:#f7f8fa;border-left:3px solid #cdb676;">{!! nl2br(e($remarks)) !!}</p>
@endif

<p style="margin:0;">
    You can track this ticket any time in the Flubbi app, or on our website under My Account &rsaquo; Support:
    <a href="{{ $url }}" target="_blank">{{ $url }}</a>
</p>
