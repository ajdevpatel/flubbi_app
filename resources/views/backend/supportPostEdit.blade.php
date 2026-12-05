@extends('backend.layoutIndex')



@section('bodyIndex')
    <div class="row">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center ">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1 mt-3"> Support Request Edit </h4>
                <?php /* <p class="text-muted"></p> */ ?>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-3">
                <a href="javascript:history.back()">
                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                        <span class="ti-xs ti ti-chevrons-left me-2"></span>
                        <span class="d-none d-sm-inline-block"> Back </span>
                    </button>
                </a>
            </div>
        </div>
    </div>


    <form action="{{ route('_supportPostEdit', ['key' => $data->p_id]) }}" class="add-new-user pt-0"
        id="_supportUpdateModule" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $data->p_id }}" />
        <input type="hidden" name="type" value="log_update" />
        <div class="row my-4">
            <div class="col-12 col-md-6">
                <div class="card mb-4">
                    <div class="card-body border border-success">
                        <div class="row">
                            <div class="mb-3">
                                <h5 class="text-danger mb-0 btn rounded-pill btn-outline-danger waves-effect">
                                    Ticket is currently - {{ $statuses[$data->status] ?? ucfirst((string) $data->status) }}
                                </h5>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Ticket Number</label>
                                <input type="text" class="form-control" readonly value="{{ $data->ticket_no }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" readonly value="{{ $data->name }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Mobile</label>
                                <input type="text" class="form-control" readonly value="{{ $data->phone }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">E-mail</label>
                                <input type="text" class="form-control" readonly value="{{ $data->email }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Created At </label>
                                <input type="text" class="form-control" readonly value="{{ $data->created_at }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Updated At </label>
                                <input type="text" class="form-control" readonly value="{{ $data->updated_at }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card mb-4">
                    <div class="card-body border border-Request Reason">
                        <div class="row">
                            <div class="mb-3">
                                <label class="form-label" for="name">Request Reason</label>
                                <textarea name="message" class="form-control" disabled rows="2" readonly placeholder="Description">{{ $data->reason_label }}</textarea>
                            </div>
                            <div class="mb-3">
                                <div class="alert alert-warning border border-warning">
                                    <strong>Customer : </strong> {{ $data->message }}
                                </div>
                                {{-- <hr class="">
                                @foreach ($logs as $k => $v)
                                    <div class="alert alert-success border border-success">
                                        <strong>Admin : <small>{{ $v->created_at }} </small> || status : <small>
                                                @if ($v->status == 'open')
                                                    Open
                                                @elseif($v->status == 'processing')
                                                    Processing
                                                @elseif($v->status == 'close/no response')
                                                    Close/No Response
                                                @elseif($v->status == 'hold')
                                                    Hold
                                                @elseif($v->status == 'reopen')
                                                    Re-Open
                                                @elseif($v->status == 'solve')
                                                    Solve
                                                @endif
                                            </small> </strong>
                                        <br> <b> Remarks : </b> {{ $v->message }}
                                    </div>
                                @endforeach --}}
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="type">Status</label>
                                <select name="status" class="form-select" data-allow-clear="true">
                                    @foreach ($statuses as $status_key => $status_label)
                                        <option @selected($data->status == $status_key) value="{{ $status_key }}">{{ $status_label }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">The customer gets an email when the status changes.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="name">Remarks (shown to the customer)</label>
                                <textarea name="remarks" class="form-control" rows="6" maxlength="2000" placeholder="Reply to the customer" required>{{ $data->admin_reply }}</textarea>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-label-linkedin me-sm-3 ">
                                    <span class="ti-xs ti ti-square-plus me-2"></span> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

    @php
        $historyBadges = [
            'open' => ['bg-label-warning', 'Open'],
            'in_progress' => ['bg-label-info', 'In Progress'],
            'processing' => ['bg-label-info', 'Processing'],
            'hold' => ['bg-label-primary', 'Hold'],
            'reopen' => ['bg-label-info', 'Re-open'],
            'resolved' => ['bg-label-success', 'Resolved'],
            'solve' => ['bg-label-success', 'Solve'],
            'closed' => ['bg-label-secondary', 'Closed'],
            'close/no response' => ['bg-label-danger', 'Close/No Response'],
        ];
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">Status History</h5>
                <div class="card-body">
                    @if (empty($history) || count($history) === 0)
                        <p class="text-muted mb-0">No status changes recorded yet.</p>
                    @else
                        <ul class="timeline mb-0">
                            @foreach ($history as $h)
                                @php
                                    $b = $historyBadges[$h->status] ?? ['bg-label-secondary', ucfirst((string) $h->status)];
                                @endphp
                                <li class="timeline-item timeline-item-transparent border-left-dashed">
                                    <span class="timeline-point timeline-point-primary"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header mb-1">
                                            <span class="badge {{ $b[0] }}">{{ $b[1] }}</span>
                                            <small class="text-muted">
                                                {{ $h->created_at ? date('d M Y, h:i A', strtotime($h->created_at)) : '-' }}
                                            </small>
                                        </div>
                                        <p class="mb-1">
                                            <strong>By:</strong> {{ !empty($h->admin_name) ? e($h->admin_name) : 'System' }}
                                        </p>
                                        @if (!empty($h->remarks))
                                            <p class="mb-0 text-body">
                                                <strong>Remarks:</strong> {{ e($h->remarks) }}
                                            </p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5" />
@endsection


@section('jsIndex')
    <script src="{{ asset('appassets/layout/supportPostIndex.js') }}"></script>
@endsection
