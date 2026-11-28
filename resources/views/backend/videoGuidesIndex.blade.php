@extends('backend.layoutIndex')

@section('bodyIndex')
    <div class="row">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1 mt-3"> Video Guides </h4>
                <p class="text-muted mb-0">These videos show on the website's Video Guides pages and in the mobile app.</p>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach ($guides as $slug => $guide)
            @php
                $video_url = (string) ($options[$guide['video_key']] ?? '');
                $video_type = (string) ($options[$guide['video_key'] . '_type'] ?? 'auto');
            @endphp
            <div class="col-12 col-lg-6">
                <div class="card mb-4">
                    <div class="card-body border border-primary">
                        <form action="{{ route('_videoGuidesIndex') }}" method="POST" class="js-video-guide-form">
                            @csrf
                            <input type="hidden" name="guide" value="{{ $slug }}" />
                            <div class="mb-3">
                                <h5 class="text-danger mb-0 btn rounded-pill btn-outline-danger waves-effect">{{ $guide['label'] }} video</h5>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">YouTube link</label>
                                <input type="text" name="video" class="form-control js-video-url" maxlength="255"
                                    placeholder="https://youtube.com/shorts/... or https://www.youtube.com/watch?v=..."
                                    value="{{ $video_url }}" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Video shape</label>
                                <select name="video_type" class="form-select js-video-type">
                                    <option value="auto" @selected('auto' === $video_type)>Auto (from the link)</option>
                                    <option value="short" @selected('short' === $video_type)>Short (vertical)</option>
                                    <option value="long" @selected('long' === $video_type)>Long (wide)</option>
                                </select>
                                <small class="text-muted">Auto shows a /shorts/ link as a vertical video and any other link as a wide video.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preview</label>
                                <div class="vg-preview js-video-preview"></div>
                                <small class="text-muted">If the preview shows an error (for example "age-restricted"), the video will not play on the website either.</small>
                            </div>
                            <div class="mb-0">
                                <button type="submit" class="btn btn-label-linkedin me-sm-3">
                                    <span class="ti-xs ti ti-square-plus me-2"></span> Save
                                </button>
                                <a href="{{ route('_videoGuideIndex', $slug) }}" target="_blank" class="btn btn-label-secondary">
                                    <span class="ti-xs ti ti-external-link me-2"></span> View page
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <hr class="my-5" />
@endsection

@section('inlineStyleIndex')
    <style>
        .vg-preview {
            position: relative;
            width: 100%;
            max-width: 480px;
            aspect-ratio: 16 / 9;
            border-radius: 10px;
            overflow: hidden;
            background: #09162f;
        }

        .vg-preview.is-vertical {
            max-width: 230px;
            aspect-ratio: 9 / 16;
        }

        .vg-preview iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .vg-preview__empty {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            color: #fff;
            font-size: 13px;
            text-align: center;
        }
    </style>
@endsection

@section('jsIndex')
    <script src="{{ asset('appassets/layout/videoGuidesIndex.js') }}"></script>
@endsection
