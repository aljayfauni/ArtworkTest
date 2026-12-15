@extends('adminlte::page')

@section('title', 'RFA Details #' . ($item_detail->id ?? ''))
@section('plugins.Sweetalert2', true)

@section('content')
@php
    $currentStatus = trim($item_detail->status ?? '');

    $statusBadgeClass = match (strtolower($currentStatus)) {
        'verified', 'good to print', 'finish', 'proofread approved' => 'status-success',
        'for item code creation', 'for file verification', 'review',
        'verifying', 'proofreading', 'submit to client',
        'awaiting for client approval' => 'status-warning',
        'for revision', 'for rework', 'for artwork revision', 'failed' => 'status-danger',
        default => 'status-info',
    };

    $imageType = $item_detail->image_type ?? '—';
    if (is_array($imageType)) {
        $imageType = implode(', ', $imageType);
    } else {
        $imageType = str_replace(
            ['[', ']', '"', 'Missing Image(s)'],
            ['', '', '', 'Missing Image'],
            (string) $imageType
        );
    }
@endphp

<div class="container-fluid rfa-page py-4">
    <div class="rfa-content">

        {{-- Top navigation/actions --}}
        <div class="rfa-toolbar">
            <div class="rfa-toolbar-left">
                @can('is-traffic')
                    <a href="{{ route('traffic_officer.all') }}" class="btn rfa-btn rfa-btn-light">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Traffic List</span>
                    </a>
                @endcan

                @can('is-admin')
                    <a href="{{ route('rfa_file_list') }}" class="btn rfa-btn rfa-btn-light">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to RFA List</span>
                    </a>
                @endcan

                @can('is-supervisor')
                    <a href="{{ route('gd_supervisor') }}" class="btn rfa-btn rfa-btn-light">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to RFA List</span>
                    </a>
                @endcan
            </div>

            <div class="rfa-toolbar-right">
                <button type="button" onclick="window.print()" class="btn rfa-btn rfa-btn-light">
                    <i class="fas fa-print"></i>
                    <span>Print</span>
                </button>

                <a href="{{ route('getActivityLogsByItem', ['ref' => $item_detail->rfa_reference]) }}"
                   class="btn rfa-btn rfa-btn-light">
                    <i class="fas fa-history"></i>
                    <span>Activity Logs</span>
                </a>
            </div>
        </div>

        <main class="rfa-shell">

            {{-- Record header --}}
            <section class="rfa-hero">
                <div class="rfa-hero-main">
                    <div class="rfa-eyebrow">
                        <span class="rfa-reference">
                            <i class="fas fa-hashtag"></i>
                            {{ $item_detail->rfa_reference ?? 'No reference' }}
                        </span>

                        @if(filled($item_detail->item_code))
                            <span class="rfa-item-code">
                                <i class="fas fa-barcode"></i>
                                {{ $item_detail->item_code }}
                            </span>
                        @endif

                        @if(filled($item_detail->created_at))
                            <span class="rfa-created">
                                <i class="far fa-clock"></i>
                                {{ $item_detail->created_at }}
                            </span>
                        @endif
                    </div>

                    <h1 class="rfa-client-title">
                        {{ $item_detail->client_name ?? 'RFA Details' }}
                    </h1>

                    <div class="rfa-current-status">
                        <span class="rfa-current-status-label">Current status</span>
                        <span class="rfa-status {{ $statusBadgeClass }}">
                            <span class="rfa-status-dot"></span>
                            {{ $currentStatus ?: 'Unknown' }}
                        </span>
                    </div>
                </div>

                {{-- Role-based actions --}}
                <div class="rfa-hero-actions">
                    @can('is-admin')
                        @if(filled($item_detail->file_link) && $currentStatus !== 'Submit To Ao')
                            <a href="{{ $item_detail->file_link }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn rfa-btn rfa-btn-primary">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Open File</span>
                            </a>
                        @elseif(empty($item_detail->file_link))
                            <span class="rfa-no-file">
                                <i class="fas fa-link"></i> No file link
                            </span>
                        @endif

                        @if($currentStatus === 'Submit To Ao')
                            <button type="button"
                                class="btn rfa-btn btn-primary btn-ao-submit-to-client"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-paper-plane"></i>
                                <span>Submit to Client</span>
                            </button>

                        @elseif($currentStatus === 'Submit To Client')
                            <button type="button"
                                class="btn rfa-btn btn-primary btn-ao-waiting-for-client-approval"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-hourglass-half"></i>
                                <span>Await Client Approval</span>
                            </button>

                        @elseif($currentStatus === 'Awaiting For Client Approval')
                            <button type="button"
                                class="btn rfa-btn btn-danger btn-ao-for-rework-artist"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-undo"></i>
                                <span>Send for Rework</span>
                            </button>

                            <button type="button"
                                class="btn rfa-btn btn-success btn-ao-good-to-print"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-check"></i>
                                <span>Good to Print</span>
                            </button>
                        @endif
                    @endcan

                    @can('is-traffic')
                        @php
                            $excludedStatuses = [
                                'Verified',
                                'Verifying',
                                'finish',
                                'ProofReading',
                                'ProofRead Approved',
                                'ProofReaded',
                                'Assigned To Artist',
                            ];
                        @endphp

                        @if(!in_array($currentStatus, $excludedStatuses, true))
                            <button type="button"
                                class="btn rfa-btn btn-warning btn-traffic-verify"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-search"></i>
                                <span>Start Verify</span>
                            </button>
                        @elseif($currentStatus === 'Verifying')
                            <button type="button"
                                class="btn rfa-btn btn-success btn-traffic-verified"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-check"></i>
                                <span>Complete Verification</span>
                            </button>

                            <button type="button"
                                class="btn rfa-btn btn-danger btn-traffic-for-revision"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-times"></i>
                                <span>For Revision</span>
                            </button>
                        @endif

                        @if($currentStatus === 'finish')
                            <button type="button"
                                class="btn rfa-btn btn-primary btn-traffic-proof_reading"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-spell-check"></i>
                                <span>Start Proofreading</span>
                            </button>
                        @elseif($currentStatus === 'ProofReading')
                            <button type="button"
                                class="btn rfa-btn btn-success btn-traffic-done-proof_reading"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-check"></i>
                                <span>Complete Proofreading</span>
                            </button>

                            <button type="button"
                                class="btn rfa-btn btn-danger btn-traffic-for-revision-artist"
                                data-id="{{ $item_detail->rfa_reference }}"
                                data-item-code="{{ $item_detail->item_code }}"
                                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                                data-item-desc="{{ $item_detail->file_info }}"
                                data-client-name="{{ $item_detail->client_name }}">
                                <i class="fas fa-undo"></i>
                                <span>Return for Revision</span>
                            </button>
                        @endif
                    @endcan

                    @can('is-artist')
                        @if($currentStatus === 'Assigned To Artist')
                            <a class="btn rfa-btn rfa-btn-primary"
                               href="{{ url('/artwork/' . $item_detail->item_code) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="fas fa-eye"></i>
                                <span>Go to Artwork</span>
                            </a>
                        @endif
                    @endcan

                    @can('is-supervisor')
                        @php
                            $hasItemCode = filled($item_detail->item_code);
                            $assessStatuses = [
                                'Assigned To Artist',
                                'GD to Assign Artist',
                                'Verified',
                                'GD Assess',
                                'For Revision',
                            ];
                        @endphp

                        @if(in_array($currentStatus, ['For Item Code Creation', 'Submitted'], true))
                            <span class="rfa-submitted-label">
                                <i class="fas fa-check-circle"></i> Submitted back to AO
                            </span>
                        @endif

                        @if($hasItemCode && $currentStatus === 'For Item Code Creation')
                            <button type="button"
                                class="btn rfa-btn btn-warning btn-reassess-with-item-code"
                                data-id="{{ $item_detail->id }}"
                                data-rfareference="{{ $item_detail->rfa_reference }}"
                                data-client="{{ $item_detail->client_name ?? '' }}">
                                <i class="fas fa-redo"></i>
                                <span>Re-assess</span>
                            </button>
                        @endif

                        @if(in_array($currentStatus, $assessStatuses, true) && $hasItemCode)
                            @php $isReAssess = $currentStatus === 'GD Assess'; @endphp
                            <button type="button"
                                class="btn rfa-btn btn-primary btn-assess-with-item-code"
                                data-id="{{ $item_detail->id }}"
                                data-rfareference="{{ $item_detail->rfa_reference }}"
                                data-client="{{ $item_detail->client_name ?? '' }}">
                                <i class="fas fa-{{ $isReAssess ? 'redo' : 'play' }}"></i>
                                <span>{{ $isReAssess ? 'Re-assess' : 'Start Assessment' }}</span>
                            </button>
                        @elseif(in_array($currentStatus, $assessStatuses, true) || $currentStatus === 'For File Verification')
                            <button type="button"
                                class="btn rfa-btn btn-primary btn-assess"
                                data-id="{{ $item_detail->id }}"
                                data-rfareference="{{ $item_detail->rfa_reference }}"
                                data-client="{{ $item_detail->client_name ?? '' }}">
                                <i class="fas fa-play"></i>
                                <span>Start Assessment</span>
                            </button>
                        @endif
                    @endcan
                </div>
            </section>

            {{-- Details --}}
            <div class="rfa-body">
                <div class="row">

                    {{-- General information --}}
                    <div class="col-12 mb-3">
                        <section class="rfa-section">
                            <header class="rfa-section-header">
                                <span class="rfa-section-icon icon-indigo">
                                    <i class="fas fa-layer-group"></i>
                                </span>
                                <div>
                                    <h2>General Information</h2>
                                    <p>Client and supplied-file details</p>
                                </div>
                            </header>

                            <div class="rfa-fields">
                                <div class="rfa-field">
                                    <span>RFA Reference</span>
                                    <strong>{{ $item_detail->rfa_reference ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Client Name</span>
                                    <strong>{{ $item_detail->client_name ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Item Code</span>
                                    <strong class="rfa-code">{{ $item_detail->item_code ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>AO Name</span>
                                    <strong>{{ $item_detail->ao_name ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>File Information</span>
                                    <strong>{{ $item_detail->file_info ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Application</span>
                                    <strong>{{ $item_detail->application ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>File Source</span>
                                    <strong>{{ $item_detail->file_source ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Other File Source</span>
                                    <strong>{{ $item_detail->file_source_other ?? '—' }}</strong>
                                </div>

                                <div class="rfa-field rfa-field-full">
                                    <span>File Link</span>
                                    @if(filled($item_detail->file_link))
                                        <a href="{{ $item_detail->file_link }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="rfa-file-link">
                                            <i class="fas fa-external-link-alt"></i>
                                            Open supplied file
                                            <small>{{ $item_detail->file_link }}</small>
                                        </a>
                                    @else
                                        <strong class="rfa-muted">No file link provided</strong>
                                    @endif
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Print/design details: below General Information --}}
                    <div class="col-12 mb-3">
                        <section class="rfa-section">
                            <header class="rfa-section-header">
                                <span class="rfa-section-icon icon-cyan">
                                    <i class="fas fa-vector-square"></i>
                                </span>
                                <div>
                                    <h2>Print &amp; Design Specs</h2>
                                    <p>Dimensions, colors, and production specs</p>
                                </div>
                            </header>

                            <div class="rfa-fields">
                                <div class="rfa-field">
                                    <span>Spread Size</span>
                                    <strong>{{ $item_detail->spread_size ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Folded Size</span>
                                    <strong>{{ $item_detail->folded_size ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Spread Height</span>
                                    <strong>{{ $item_detail->spread_h ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Folded Height</span>
                                    <strong>{{ $item_detail->folded_h ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Spread Width</span>
                                    <strong>{{ $item_detail->spread_w ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Folded Width</span>
                                    <strong>{{ $item_detail->folded_w ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Spread Length</span>
                                    <strong>{{ $item_detail->spread_l ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Folded Length</span>
                                    <strong>{{ $item_detail->folded_l ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Image Type</span>
                                    <strong>{{ $imageType ?: '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Number of Colors</span>
                                    <strong>{{ $item_detail->num_of_colors ?? '0' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Colors</span>
                                    <strong>{{ $item_detail->colors ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Text Specs</span>
                                    <strong>{{ $item_detail->text_specs ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Other Specs 1</span>
                                    <strong>{{ $item_detail->other_specs1 ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Other Specs 2</span>
                                    <strong>{{ $item_detail->other_specs2 ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>Other Specs 3</span>
                                    <strong>{{ $item_detail->other_specs3 ?? '—' }}</strong>
                                </div>
                                <div class="rfa-field">
                                    <span>With LSD</span>
                                    <strong>
                                        <span class="rfa-yes-no {{ $item_detail->with_lsd ? 'is-yes' : 'is-no' }}">
                                            {{ $item_detail->with_lsd ? 'Yes' : 'No' }}
                                        </span>
                                    </strong>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Workflow --}}
                    <div class="col-md-6 mb-3">
                        <section class="rfa-section">
                            <header class="rfa-section-header">
                                <span class="rfa-section-icon icon-emerald">
                                    <i class="fas fa-stream"></i>
                                </span>
                                <div>
                                    <h2>Workflow &amp; Status</h2>
                                    <p>Current progress of this RFA</p>
                                </div>
                            </header>

                            <div class="rfa-fields">
                                <div class="rfa-field">
                                    <span>Current Status</span>
                                    <strong>
                                        <span class="rfa-status {{ $statusBadgeClass }}">
                                            <span class="rfa-status-dot"></span>
                                            {{ $currentStatus ?: '—' }}
                                        </span>
                                    </strong>
                                </div>

                                @if($currentStatus === 'resume')
                                    <div class="rfa-field">
                                        <span>Artist Progress</span>
                                        <strong class="rfa-progress-running">
                                            <i class="fas fa-play-circle"></i> Running — artist working
                                        </strong>
                                    </div>
                                @elseif($currentStatus === 'pause')
                                    <div class="rfa-field">
                                        <span>Artist Progress</span>
                                        <strong class="rfa-progress-paused">
                                            <i class="fas fa-pause-circle"></i> Paused
                                        </strong>
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    {{-- Assigned artists --}}
                    <div class="col-md-6 mb-3">
                        <section class="rfa-section">
                            <header class="rfa-section-header">
                                <span class="rfa-section-icon icon-violet">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div>
                                    <h2>Assigned Artists</h2>
                                    <p>Primary and companion artists</p>
                                </div>
                            </header>

                            <div class="rfa-fields">
                                <div class="rfa-field">
                                    <span>Primary Artist</span>
                                    <strong>
                                        @forelse($artist as $artistItem)
                                            <span class="rfa-person-chip">
                                                <i class="fas fa-user"></i>
                                                {{ $artistItem->ArtistName }}
                                            </span>
                                        @empty
                                            <span class="rfa-muted">Unassigned</span>
                                        @endforelse
                                    </strong>
                                </div>

                                <div class="rfa-field">
                                    <span>Companion Artist</span>
                                    <strong>
                                        @forelse($companionArtists as $companion)
                                            <span class="rfa-person-chip companion-chip">
                                                <i class="fas fa-user-friends"></i>
                                                {{ $companion->ArtistName }}
                                            </span>
                                        @empty
                                            <span class="rfa-muted">Unassigned</span>
                                        @endforelse
                                    </strong>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12 mb-3">
                        <section class="rfa-section">
                            <header class="rfa-section-header">
                                <span class="rfa-section-icon icon-amber">
                                    <i class="fas fa-align-left"></i>
                                </span>
                                <div>
                                    <h2>Notes &amp; Remarks</h2>
                                    <p>Additional information for this request</p>
                                </div>
                            </header>

                            <div class="rfa-notes">
                                {{ $item_detail->description ?: 'No notes provided.' }}
                            </div>
                        </section>
                    </div>

                </div>
            </div>
        </main>
    </div>
</div>
@stop

@section('css')
<style>
    :root {
        --rfa-ink: #172033;
        --rfa-muted: #64748b;
        --rfa-line: #dce3ec;
        --rfa-page: #edf1f6;
        --rfa-card: #ffffff;
        --rfa-primary: #4059c7;
    }

    .content-wrapper,
    .rfa-page {
        background: var(--rfa-page) !important;
    }

    .rfa-page {
        min-height: calc(100vh - 57px);
        padding: 26px 24px !important;
    }

    .rfa-content {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
    }

    .rfa-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .rfa-toolbar-left,
    .rfa-toolbar-right,
    .rfa-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .rfa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 8px 13px;
        border-radius: 9px;
        font-size: .84rem;
        font-weight: 600;
        transition: .15s ease;
    }

    .rfa-btn-light {
        color: #334155;
        background: #fff;
        border: 1px solid #d5dde7;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .rfa-btn-light:hover {
        color: #172033;
        background: #f8fafc;
        border-color: #aab7c8;
    }

    .rfa-btn-primary {
        color: #fff;
        background: var(--rfa-primary);
        border-color: var(--rfa-primary);
    }

    .rfa-btn-primary:hover {
        color: #fff;
        background: #3349ad;
        border-color: #3349ad;
    }

    .rfa-shell {
        overflow: hidden;
        background: var(--rfa-card);
        border: 1px solid #dce3ec;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(31, 45, 61, .07);
    }

    .rfa-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 22px;
        padding: 25px 28px;
        background: linear-gradient(120deg, #fff 0%, #f6f8fc 100%);
        border-bottom: 1px solid var(--rfa-line);
    }

    .rfa-hero-main {
        min-width: 250px;
    }

    .rfa-eyebrow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 13px;
    }

    .rfa-reference,
    .rfa-item-code,
    .rfa-created {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        font-size: .78rem;
        font-weight: 600;
    }

    .rfa-reference,
    .rfa-item-code {
        padding: 6px 10px;
        background: #edf1f8;
        border: 1px solid #dae2ed;
        border-radius: 999px;
    }

    .rfa-created {
        color: var(--rfa-muted);
        padding: 5px 2px;
    }

    .rfa-client-title {
        margin: 0 0 12px;
        color: var(--rfa-ink);
        font-size: 1.65rem;
        font-weight: 750;
        letter-spacing: -.035em;
        overflow-wrap: anywhere;
    }

    .rfa-current-status {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .rfa-current-status-label {
        color: #64748b;
        font-size: .8rem;
        font-weight: 600;
    }

    .rfa-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        width: fit-content;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .rfa-status-dot {
        width: 7px;
        height: 7px;
        background: currentColor;
        border-radius: 50%;
    }

    .status-success {
        color: #187344;
        background: #e7f6ed;
        border-color: #bee7cc;
    }

    .status-warning {
        color: #946200;
        background: #fff5d9;
        border-color: #f1dda2;
    }

    .status-danger {
        color: #b42332;
        background: #fff0f0;
        border-color: #f3c4c8;
    }

    .status-info {
        color: #3155a4;
        background: #eaf1ff;
        border-color: #cbd9fa;
    }

    .rfa-hero-actions {
        justify-content: flex-end;
        max-width: 520px;
    }

    .rfa-hero-actions .btn {
        margin: 0;
    }

    .rfa-no-file,
    .rfa-submitted-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        color: #64748b;
        background: #f1f5f9;
        border: 1px solid #dce3ec;
        border-radius: 8px;
        font-size: .8rem;
        font-weight: 600;
    }

    .rfa-submitted-label {
        color: #187344;
        background: #e7f6ed;
        border-color: #bee7cc;
    }

    .rfa-body {
        padding: 24px;
    }

    .rfa-section {
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dce3ec;
        border-radius: 12px;
        box-shadow: 0 2px 7px rgba(31, 45, 61, .035);
    }

    .rfa-section-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 16px;
        background: #f3f6fa;
        border-bottom: 1px solid #e0e6ee;
    }

    .rfa-section-header h2 {
        margin: 0;
        color: #243047;
        font-size: .92rem;
        font-weight: 700;
    }

    .rfa-section-header p {
        margin: 3px 0 0;
        color: #78859a;
        font-size: .74rem;
    }

    .rfa-section-icon {
        display: inline-flex;
        flex: 0 0 34px;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        font-size: .86rem;
    }

    .icon-indigo {
        color: #4338ca;
        background: #e5e9ff;
    }

    .icon-cyan {
        color: #087990;
        background: #ddf5f8;
    }

    .icon-emerald {
        color: #07805d;
        background: #def4e9;
    }

    .icon-violet {
        color: #7542b8;
        background: #f0e7fb;
    }

    .icon-amber {
        color: #a65d00;
        background: #fff1cf;
    }

    .rfa-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 15px;
    }

    .rfa-field {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        min-height: 66px;
        padding: 10px 12px;
        background: #f7f9fc;
        border: 1px solid #e7ecf2;
        border-radius: 8px;
    }

    .rfa-field > span:first-child {
        margin-bottom: 5px;
        color: #6b778b;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .015em;
    }

    .rfa-field strong {
        color: #1e293b;
        font-size: .85rem;
        font-weight: 600;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .rfa-field-full {
        grid-column: 1 / -1;
    }

    .rfa-code {
        color: #3730a3 !important;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .rfa-muted {
        color: #94a3b8 !important;
        font-weight: 500 !important;
    }

    .rfa-file-link {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        color: #3155bd;
        font-size: .84rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .rfa-file-link:hover {
        color: #213f9c;
        text-decoration: underline;
    }

    .rfa-file-link small {
        max-width: 100%;
        color: #7b8799;
        font-size: .72rem;
        font-weight: 400;
        overflow-wrap: anywhere;
    }

    .rfa-yes-no {
        display: inline-block;
        padding: 4px 10px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .76rem;
        font-weight: 700;
    }

    .rfa-yes-no.is-yes {
        color: #187344;
        background: #e7f6ed;
        border-color: #bee7cc;
    }

    .rfa-yes-no.is-no {
        color: #526174;
        background: #edf1f5;
        border-color: #d5dde7;
    }

    .rfa-progress-running {
        color: #187344 !important;
    }

    .rfa-progress-paused {
        color: #a65d00 !important;
    }

    .rfa-person-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        margin: 2px 4px 2px 0;
        padding: 5px 9px;
        color: #334155;
        background: #edf1ff;
        border: 1px solid #d8defb;
        border-radius: 999px;
        font-size: .76rem;
        font-weight: 600;
    }

    .companion-chip {
        color: #08744f;
        background: #e8f7ef;
        border-color: #c9ead7;
    }

    .rfa-notes {
        min-height: 82px;
        padding: 17px;
        color: #334155;
        background: #fafbfd;
        font-size: .88rem;
        line-height: 1.65;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    @media (max-width: 767.98px) {
        .rfa-page {
            padding: 15px !important;
        }

        .rfa-toolbar {
            align-items: stretch;
        }

        .rfa-toolbar-left,
        .rfa-toolbar-right {
            width: 100%;
        }

        .rfa-toolbar-right {
            justify-content: flex-start;
        }

        .rfa-hero {
            padding: 20px;
        }

        .rfa-hero-actions {
            justify-content: flex-start;
            max-width: none;
        }

        .rfa-body {
            padding: 14px;
        }
    }

    @media (max-width: 480px) {
        .rfa-fields {
            grid-template-columns: 1fr;
        }

        .rfa-field-full {
            grid-column: auto;
        }

        .rfa-client-title {
            font-size: 1.35rem;
        }

        .rfa-btn {
            padding: 8px 10px;
            font-size: .78rem;
        }
    }

    @media print {
        .content-wrapper,
        .rfa-page {
            background: #fff !important;
        }

        .rfa-toolbar,
        .rfa-hero-actions,
        .main-header,
        .main-sidebar,
        .control-sidebar,
        .rfa-btn {
            display: none !important;
        }

        .rfa-page {
            padding: 0 !important;
        }

        .rfa-shell,
        .rfa-section {
            border: 1px solid #bbb !important;
            box-shadow: none !important;
        }

        .rfa-section-header,
        .rfa-field {
            background: #f2f2f2 !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .rfa-section {
            margin-bottom: 12px;
            break-inside: avoid;
        }
    }
</style>
@stop

@section('js')
    @include('partials.modal.supplied_file_verification')
    @include('partials.modal.supplied_file_verification_no_item_code')


<div class="modal fade" id="reasoModal" tabindex="-1" role="dialog" aria-labelledby="reasoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form
            id="reasonRemarksForm"
            data-url="{{ route('forRevisionReason', ['ref' => $item_detail->rfa_reference]) }}"
        >
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reasoModalLabel">Reason</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <label for="reasonRemarks">Remarks <span class="text-danger">*</span></label>
                    <textarea
                        id="reasonRemarks"
                        name="remarks"
                        class="form-control"
                        rows="4"
                        maxlength="2000"
                        required
                        placeholder="Enter why this item is for revision..."
                    ></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" id="confirmReasonBtn" class="btn btn-warning">
                        Confirm
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
    {{-- end --}}
<script>
$(function () {
    // Keep the existing live clock if these elements are present elsewhere in the layout.
    function updateClock() {
        const now = new Date();
        $('#live-time').text(now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        }));
        $('#live-date').text(now.toLocaleDateString('en-US', {
            weekday: 'long',
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        }));
    }

    if ($('#live-time').length || $('#live-date').length) {
        updateClock();
        setInterval(updateClock, 1000);
    }

    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content');
    }

    function statusPayload($btn, status) {
        return {
            status: status,
            id: $btn.data('id'),
            rfa_reference: $btn.data('rfa-reference'),
            item_code: $btn.data('item-code'),
            item_desc: $btn.data('item-desc'),
            client_name: $btn.data('client-name')
        };
    }

    function updateStatus($btn, status, endpoint, title, successMessage) {
        const payload = statusPayload($btn, status);

        Swal.fire({
            title: title,
            text: 'Continue with this status update?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: endpoint,
                type: 'POST',
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken()
                }
            })
            .done(function (response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || successMessage,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(function () {
                    window.location.href =
                        '/getArtworkFileDetail/' + encodeURIComponent(payload.rfa_reference);
                });
            })
            .fail(function (xhr) {
                Swal.fire({
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });
            });
        });
    }

    // Traffic workflow
    $(document).on('click', '.btn-traffic-verify', function () {
        const $btn = $(this);
        const payload = statusPayload($btn, 'Verifying');

        Swal.fire({
            title: 'Start Verification?',
            text: 'Start verifying ' + (payload.rfa_reference || 'this RFA') +
                ' for ' + (payload.client_name || 'this client') + '?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, start',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '/traffic_update-supplied-status',
                type: 'POST',
                data: payload,
                headers: { 'X-CSRF-TOKEN': getCsrfToken() }
            })
            .done(function (response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Verifying.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(function () {
                    window.location.href =
                        '/getArtworkFileDetail/' + encodeURIComponent(payload.rfa_reference);
                });
            })
            .fail(function (xhr) {
                Swal.fire({
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });
            });
        });
    });

    $(document).on('click', '.btn-traffic-verified', function () {
        updateStatus($(this), 'Verified', '/traffic_update-supplied-status',
            'Complete Verification?', 'Status updated to Verified.');
    });

    // $(document).on('click', '.btn-traffic-for-revision', function () {




    //     updateStatus($(this), 'For Revision', '/traffic_update-supplied-status',
    //         'Send for Revision?', 'Status updated to For Revision.');
    // });

    $(document).ready(function () {
    let $triggerBtn = null;

    $(document).on('click', '.btn-traffic-for-revision', function (e) {
        e.preventDefault();
        $triggerBtn = $(this);

        $('#reasonRemarks').val('');
        $('#reasoModal').modal('show');
    });

    // $(document).on('submit', '#reasonRemarksForm', function (e) {
    //     e.preventDefault();

    //     const remarks = $('#reasonRemarks').val().trim();
    //     if (!remarks) {
    //         $('#reasonRemarks').focus();
    //         return;
    //     }

    //     $('#reasoModal').modal('hide');

    //     updateStatus(
    //         $triggerBtn,
    //         'For Revision',
    //         '/traffic_update-supplied-status',
    //         'Send for Revision?',
    //         'Status updated to For Revision.',
    //         remarks
    //     );
    // });

            $('#reasonRemarksForm').on('submit', function (event) {
            event.preventDefault();

            const remarks = $('#reasonRemarks').val().trim();

            if (!remarks) {
                $('#reasoModal').focus();
                return;
            }

            const $button = $('#confirmReasonBtn');
            $button.prop('disabled', true);

            $.ajax({
                url: $(this).data('url'),
                type: 'POST',
                data: {
                    // _token: csrfToken,
                    remarks
                },

                success() {
                    $('#reasoModal').modal('hide');
                    sendTimerAction('pause');
                },

                error(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Could not save remarks',
                        text: xhr.responseJSON?.message || 'Please try again.'
                    });
                },

                complete() {
                    $button.prop('disabled', false);
                }
            });
        });
});

    $(document).on('click', '.btn-traffic-proof_reading', function () {
        updateStatus($(this), 'ProofReading', '/traffic_update-supplied-status',
            'Start Proofreading?', 'Status updated to ProofReading.');
    });

    $(document).on('click', '.btn-traffic-done-proof_reading', function () {
        updateStatus($(this), 'ProofRead Approved', '/traffic_update-supplied-status',
            'Complete Proofreading?', 'Proofreading has been completed.');
    });

    $(document).on('click', '.btn-traffic-for-revision-artist', function () {
        updateStatus($(this), 'For Artwork Revision', '/traffic_update-supplied-status',
            'Return Artwork for Revision?', 'Artwork sent back for revision.');
    });

    // Admin/AO workflow
    $(document).on('click', '.btn-ao-submit-to-client', function () {
        updateStatus($(this), 'Submit To Client', '/ao_update-supplied-status',
            'Submit to Client?', 'Status updated to Submit To Client.');
    });

    $(document).on('click', '.btn-ao-waiting-for-client-approval', function () {
        updateStatus($(this), 'Awaiting For Client Approval', '/ao_update-supplied-status',
            'Request Client Approval?', 'Status updated to Awaiting For Client Approval.');
    });

    $(document).on('click', '.btn-ao-good-to-print', function () {
        updateStatus($(this), 'Good To Print', '/ao_update-supplied-status',
            'Mark as Good To Print?', 'Status updated to Good To Print.');
    });

    $(document).on('click', '.btn-ao-for-rework-artist', function () {
        updateStatus($(this), 'For Rework', '/ao_update-supplied-status',
            'Send back for Rework?', 'Status updated to For Rework.');
    });

    function parseImageTypes(imageTypes) {
        if (typeof imageTypes === 'string') {
            try {
                imageTypes = JSON.parse(imageTypes);
            } catch (error) {
                imageTypes = [];
            }
        }
        return Array.isArray(imageTypes) ? imageTypes : [];
    }

    function checkInputsByName(name, values) {
        $('input[name="' + name + '"]').prop('checked', false);
        values.forEach(function (value) {
            $('input[name="' + name + '"]').filter(function () {
                return this.value === value;
            }).prop('checked', true);
        });
    }

    function populateVerificationModal(data, recordId, suffix) {
        const isNoItemCode = suffix === '_no_item_code';
        const modalSelector = isNoItemCode
            ? '#verificationModal_no_item_code'
            : '#verificationModal';

        const field = function (name) {
            return $('#' + name + suffix);
        };

        field('item_code_label').text(data.item_code || '');
        field('rfa_reference_label').text(data.rfa_reference || '');
        field('rfa_reference').val(data.rfa_reference || '');
        field('verify_file_id').val(recordId);
        field('item_code').val(data.item_code || '');
        field('client').val(data.client_name || '');
        field('spread_h').val(data.spread_h || '');
        field('spread_w').val(data.spread_w || '');
        field('spread_l').val(data.spread_l || '');
        field('folded_h').val(data.folded_h || data.spread_h || '');
        field('folded_w').val(data.folded_w || data.spread_w || '');
        field('folded_l').val(data.folded_l || data.spread_l || '');
        field('default_color_text').val(data.colors || '');
        field('application').val(data.application || '');
        field('number_of_colors').val(data.num_of_colors || '');
        field('file_link').val(data.file_link || '');
        field('text_specs').val(data.text_specs || '');
        field('item_description').val(data.file_info || '');

        const fileSourceName = isNoItemCode ? 'file_source_no_item_code' : 'file_source';
        const colorName = isNoItemCode ? 'color_no_item_code' : 'color';
        const textSpecsName = isNoItemCode ? 'text_specs_no_item_code' : 'text_specs';
        const imageTypeName = isNoItemCode
            ? 'image_type_no_item_code[]'
            : 'image_type[]';

        checkInputsByName(fileSourceName, [data.file_source].filter(Boolean));
        checkInputsByName(colorName, [data.colors].filter(Boolean));
        checkInputsByName(textSpecsName, [data.text_specs].filter(Boolean));
        checkInputsByName(imageTypeName, parseImageTypes(data.image_type));

        const fileLink = data.file_link || '';
        const $fileLink = $('#modal_file_link');

        if (fileLink) {
            $fileLink.attr('href', fileLink).removeClass('d-none');
        } else {
            $fileLink.attr('href', '#').addClass('d-none');
        }

        $(modalSelector).modal('show');
    }

    function loadAssessment(recordId, withItemCode, isReassessment) {
        const modalSelector = withItemCode
            ? '#verificationModal'
            : '#verificationModal_no_item_code';

        const fetchUrl = withItemCode || isReassessment
            ? '/gd_suppliedVerified/' + encodeURIComponent(recordId)
            : '/suppliedVerifiedNoItemCode/' + encodeURIComponent(recordId);

        Swal.fire({
            title: isReassessment ? 'Start Re-assessment?' : 'Start Assessment?',
            text: isReassessment
                ? 'Do you want to re-assess this item?'
                : 'Do you want to start assessing this item?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: isReassessment ? 'Yes, re-assess' : 'Yes, start',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $(modalSelector).find('form').trigger('reset');
            $('#modal_file_link').attr('href', '#').addClass('d-none');

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                dataType: 'json'
            })
            .done(function (response) {
                if (!response.data) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Data Found',
                        text: 'No details were found for this record.'
                    });
                    return;
                }

                const suffix = withItemCode ? '' : '_no_item_code';
                populateVerificationModal(response.data, recordId, suffix);

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Assessment details loaded',
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true
                });
            })
            .fail(function () {
                $(modalSelector).modal('hide');
                Swal.fire({
                    icon: 'error',
                    title: 'Unable to Load Details',
                    text: 'Could not load the record details. Please try again.'
                });
            });
        });
    }

    // Supervisor assessment buttons
    $(document).on('click', '.btn-assess', function () {
        loadAssessment($(this).data('rfareference'), false, false);
    });

    $(document).on('click', '.btn-assess-with-item-code', function () {
        loadAssessment($(this).data('rfareference'), true, false);
    });

    $(document).on('click', '.btn-reassess-with-item-code', function () {
        loadAssessment($(this).data('rfareference'), false, true);
    });
});
</script>
@stop