@extends('adminlte::page')

@section('title', 'RFA Details #' . ($item_detail->id ?? ''))
@section('plugins.Sweetalert2', true)
@section('content')
<div class="container-fluid py-4 rfa-page">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <!-- Top Action Bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                @can('is-traffic')
                    <a href="{{ route('traffic_officer.all') }}" class="btn btn-sm rfa-ghost-btn px-3 py-2">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Traffic List
                    </a>
                @endcan
                 @can('is-admin')    
                     <a href="{{ route('rfa_file_list') }}" class="btn btn-sm rfa-ghost-btn px-3 py-2">
                        <i class="fas fa-arrow-left mr-2"></i>Back to RFA List
                    </a>
              
                @endcan
                @can('is-supervisor')
                 <a href="{{ route('gd_supervisor') }}" class="btn btn-sm rfa-ghost-btn px-3 py-2">
                        <i class="fas fa-arrow-left mr-2"></i>Back to RFA List
                    </a>
                @endcan

               

                <button type="button" onclick="window.print()" class="btn btn-sm rfa-ghost-btn px-3 py-2">
                    <i class="fas fa-print mr-2 text-indigo"></i>Print Page
                </button>
<a href="{{ route('getActivityLogsByItem', ['ref' => $item_detail->rfa_reference]) }}" class="btn btn-sm rfa-ghost-btn px-3 py-2">
    <i class="fas fa-rewind mr-2 text-indigo"></i>Activity Logs
</a>
            </div>

            <!-- Main Card -->
            <div class="card border-0 rfa-shell">
                    

@php
    $activeStatuses = [
        'Verifying',
        'ProofReading',
        'Submit To Client',
        'Awaiting For Client Approval',
        'GD Assess',
        'resume',
    ];
    $isActiveStatus = in_array($item_detail->status ?? '', $activeStatuses);
@endphp

<div id="liveActionStatusDiv"
     class="rfa-assessment-banner {{ $isActiveStatus ? '' : 'd-none' }}"
     role="status"
     aria-live="polite">
    <div class="d-flex align-items-center">
        <span class="rfa-blink-dot" aria-hidden="true"></span>
        <span>
            Live Status:
            <span id="liveActionStatusText" class="rfa-blink-text">
                {{ $isActiveStatus ? $item_detail->status : 'Idle' }}
            </span>
        </span>
    </div>
    <small id="liveActionMetaText" class="text-muted">
        @if($isActiveStatus)
            Current workflow state
        @endif
    </small>
</div>


                <!-- Hero Header -->
                <div class="card-header bg-white px-4 py-4 rfa-hero">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 8px;">
                                <span class="badge rfa-tag">
                                    <i class="fas fa-hashtag mr-1"></i>Ref: {{ $item_detail->rfa_reference ?? '—' }}
                                </span>
                                @if(!empty($item_detail->item_code))
                                    <span class="badge rfa-tag">
                                        <i class=" mr-1"></i>Item Code: {{ $item_detail->item_code }}
                                    </span>
                                @endif
                                @if(!empty($item_detail->created_at))
                                    <span class="rfa-meta-text">
                                        <i class="far fa-clock mr-1"></i>{{ $item_detail->created_at }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="rfa-client-title mt-10">
                                {{ $item_detail->client_name ?? 'RFA Details' }}
                            </h3>
                            <div class="rfa-meta-text">
                                      <span class="badge badge-info" style="font-size: 12px; padding: 6px 10px;"> Status: {{ $item_detail->status ?? ''  }}</span>    
                            </div>
                        </div>

  <div class="mt-3 mt-md-0">
    @can('is-admin')
        {{-- 1. File Link Check --}}
        @if(!empty($item_detail->file_link) && $item_detail->status != "Submit To Ao")
            <a href="{{ $item_detail->file_link }}" target="_blank" rel="noopener noreferrer"
               class="btn btn-sm rfa-action-btn px-4 py-2">
                <i class="fas fa-external-link-alt mr-2"></i>Open File Link
            </a>
        @else
            <span class="badge rfa-tag px-3 py-2">No File Link Attached</span>
        @endif

        {{-- 2. Admin Status Action Buttons --}}
        @if($item_detail->status == "Submit To Ao")
            <button type="button" 
                class="btn btn-primary btn-sm btn-ao-submit-to-client"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-paper-plane mr-1"></i> Submit to Client
            </button>

        @elseif($item_detail->status == "Submit To Client")
            <button type="button" 
                class="btn btn-primary btn-sm btn-ao-waiting-for-client-approval"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-paper-plane mr-1"></i> Awaiting For Client Approval
            </button>

        @elseif($item_detail->status == "Awaiting For Client Approval")
            <button type="button" 
                class="btn btn-danger btn-sm btn-ao-for-rework-artist"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-undo mr-1"></i> For Rework
            </button>
            <button type="button" 
                class="btn btn-success btn-sm btn-ao-good-to-print"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-check mr-1"></i> Good To Print
            </button>
        @endif
    @endcan

    @can('is-traffic')
        @php
            $excludedStatuses = ['Verified', 'Verifying', 'finish', 'ProofReading', 'ProofRead Approved', 'ProofReaded','Assigned To Artist'];
        @endphp

        {{-- 1. Verification Stage --}}
        @if(!in_array($item_detail->status, $excludedStatuses))
            <button type="button" 
                class="btn btn-warning btn-sm btn-traffic-verify"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-search mr-1"></i> Start Verify
            </button>

        @elseif($item_detail->status === 'Verifying')
            <button type="button" 
                class="btn btn-success btn-sm btn-traffic-verified"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-check mr-1"></i> Done
            </button>
            <button type="button" 
                class="btn btn-danger btn-sm btn-traffic-for-revision"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-times mr-1"></i> For Revision
            </button>
        @endif

        {{-- 2. Proofreading Stage --}}
        @if($item_detail->status == 'finish')
            <button type="button" 
                class="btn btn-primary btn-sm btn-traffic-proof_reading"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-check mr-1"></i> Proof Read
            </button>

        @elseif($item_detail->status == 'ProofReading')
            <button type="button" 
                class="btn btn-success btn-sm btn-traffic-done-proof_reading"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-check mr-1"></i> Done Proof Reading
            </button>
            <button type="button" 
                class="btn btn-danger btn-sm btn-traffic-for-revision-artist"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-undo mr-1"></i> For Revision / Re-work
            </button>
        @endif
    @endcan

    @can('is-artist')
        {{-- @php
            $excludedStatuses = ['Verified', 'Verifying', 'finish', 'ProofReading', 'ProofRead Approved', 'ProofReaded','Assigned To Artist'];
        @endphp --}}

        {{-- 1. Verification Stage --}}
   

        {{-- 2. Proofreading Stage --}}
        @if($item_detail->status == 'Assigned To Artist')
            <button type="button" 
                class="btn btn-primary btn-sm btn-artist-start-artwork"
                data-id="{{ $item_detail->rfa_reference }}"
                data-item-code="{{ $item_detail->item_code }}"
                data-rfa-reference="{{ $item_detail->rfa_reference }}"
                data-item-desc="{{ $item_detail->file_info }}"
                data-client-name="{{ $item_detail->client_name }}">
                <i class="fas fa-paint-brush mr-1"></i> Start Review Artwork
            </button>
        
        @endif
    @endcan

    @can('is-supervisor')
    <div class="btn-group btn-group-sm" role="group" aria-label="Assessment actions">

        @if ($item_detail->status === 'For Item Code Creation' || $item_detail->status === 'Submitted')
            <button type="button"
                    class="btn btn-success btn-done d-inline-flex align-items-center mr-1 px-3 py-1 rounded-pill"
                    data-id="{{ $item_detail->id }}"
                    data-rfareference="{{ $item_detail->rfa_reference }}"
                    data-client="{{ $item_detail->client_name ?? '' }}"
                    title="Mark as Done">
                <i class="fas fa-check mr-1"></i>
                <span>Done</span>
            </button>
        @endif

        @if ($item_detail->item_code != '' && $item_detail->status === 'For Item Code Creation')
            <button type="button"
                    class="btn btn-warning btn-reassess-with-item-code d-inline-flex align-items-center mr-1 px-3 py-1 rounded-pill shadow-sm"
                    data-id="{{ $item_detail->id }}"
                    data-rfareference="{{ $item_detail->rfa_reference }}"
                    data-client="{{ $item_detail->client_name ?? '' }}"
                    title="Re-Assessment">
                <i class="fas fa-redo mr-1"></i>
                <span>Re-Assess</span>
            </button>
        @endif

        @if (in_array($item_detail->status, ['Assigned To Artist', 'GD to Assign Artist', 'Verified','GD Assess','For Revision']))
            <button type="button"
                    class="btn btn-primary btn-assess-with-item-code d-inline-flex align-items-center mr-1 px-3 py-1 rounded-pill shadow-sm"
                    data-id="{{ $item_detail->id }}"
                    data-rfareference="{{ $item_detail->rfa_reference }}"
                    data-client="{{ $item_detail->client_name ?? '' }}"
                    title="Start Assessment">
                <i class="fas fa-play mr-1"></i>
                @if($item_detail->item_code != '' && $item_detail->status === 'GD Assess')
                    <span>Re-Assess</span>
                    @else
                    <span>Start Assess</span>
                @endif
                
            </button>
        @endif

        @if ($item_detail->status === 'For File Verification')
            <button type="button"
                    class="btn btn-primary btn-assess d-inline-flex align-items-center mr-1 px-3 py-1 rounded-pill shadow-sm"
                    data-id="{{ $item_detail->id }}"
                    data-rfareference="{{ $item_detail->rfa_reference }}"
                    data-client="{{ $item_detail->client_name ?? '' }}"
                    title="Start Assessment">
                <i class="fas fa-play mr-1"></i>
                <span>Start Assess</span>
            </button>
        @endif

    </div>
@endcan   

</div>

                    </div>
                </div>

                <div class="card-body px-4 py-4">

                    <!-- General & Order Info -->
                    <div class="card rfa-group mb-4">
                        <div class="card-header rfa-group-header px-3 py-2">
                            <h3 class="card-title rfa-group-title">
                                <span class="rfa-icon-box rfa-icon-indigo mr-2"><i class="fas fa-layer-group"></i></span>
                                General Info
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered rfa-grid mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 20%;">RFA Reference</th>
                                            <td style="width: 30%;">{{ $item_detail->rfa_reference ?? '—' }}</td>
                                            <th style="width: 20%;">Client Name</th>
                                            <td style="width: 30%;"><span class="rfa-strong">{{ $item_detail->client_name ?? '—' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Item Code</th>
                                            <td><span class="rfa-code-pill">{{ $item_detail->item_code ?? '—' }}</span></td>
                                            <th>AO Name</th>
                                            <td><span class="rfa-strong">{{ $item_detail->ao_name ?? '—' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>File Info</th>
                                            <td>{{ $item_detail->file_info ?? '—' }}</td>
                                            <th>Application</th>
                                            <td>{{ $item_detail->application ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>File Source</th>
                                            <td>{{ $item_detail->file_source ?? '—' }}</td>
                                            <th>File Source (Other)</th>
                                            <td>{{ $item_detail->file_source_other ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>File Link</th>
                                            <td colspan="3" class="text-break">
                                                @if(!empty($item_detail->file_link))
                                                    <a href="{{ $item_detail->file_link }}" target="_blank" rel="noopener noreferrer" class="rfa-link">
                                                        {{ $item_detail->file_link }} <i class="fas fa-arrow-up-right-from-square fa-external-link-alt ml-1 small"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Print & Design Specs -->
                    <div class="card rfa-group mb-4">
                        <div class="card-header rfa-group-header px-3 py-2">
                            <h3 class="card-title rfa-group-title">
                                <span class="rfa-icon-box rfa-icon-cyan mr-2"><i class="fas fa-vector-square"></i></span>
                                Print & Design Specs
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered rfa-grid mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 20%;">Spread Size</th>
                                            <td style="width: 30%;">{{ $item_detail->spread_size ?? '—' }}</td>
                                            <th style="width: 20%;">Folded Size</th>
                                            <td style="width: 30%;">{{ $item_detail->folded_size ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Spread Height (H)</th>
                                            <td>{{ $item_detail->spread_h ?? '—' }}</td>
                                            <th>Folded Height (H)</th>
                                            <td>{{ $item_detail->folded_h ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Spread Width (W)</th>
                                            <td>{{ $item_detail->spread_w ?? '—' }}</td>
                                            <th>Folded Width (W)</th>
                                            <td>{{ $item_detail->folded_w ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Spread Length (L)</th>
                                            <td>{{ $item_detail->spread_l ?? '—' }}</td>
                                            <th>Folded Length (L)</th>
                                            <td>{{ $item_detail->folded_l ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            
                                            <th>Image Type</th>
                                            <td>
                                                {{ str_replace(['[', ']', '"', 'Missing Image(s)'], ['', '', '', 'Missing Image'], is_array($item_detail->image_type ?? null) ? implode(', ', $item_detail->image_type) : ($item_detail->image_type ?? '—')) }}
                                            </td>
                                            {{-- <td>{{ $item_detail->image_type ?? '—' }}</td> --}}
                                            <th>Number of Colors</th>
                                            <td><span class="badge rfa-badge-cyan px-2 py-1">{{ $item_detail->num_of_colors ?? '0' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Colors</th>
                                            <td>{{ $item_detail->colors ?? '—' }}</td>
                                            <th>Text Specs</th>
                                            <td>{{ $item_detail->text_specs ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Other Specs 1</th>
                                            <td>{{ $item_detail->other_specs1 ?? '—' }}</td>
                                            <th>Other Specs 2</th>
                                            <td>{{ $item_detail->other_specs2 ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Other Specs 3</th>
                                            <td >{{ $item_detail->other_specs3 ?? '—' }}</td>
                                            <th>With LSD</th>
                                            <td >
                                                <span class="badge {{ !empty($item_detail->with_lsd) ? 'rfa-badge-yes' : 'rfa-badge-no' }} px-3 py-1">
                                                    {{ $item_detail->with_lsd ? 'Yes' : 'No' }}
                                                </span>
                                            </td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Workflow & Status -->
                    <div class="card rfa-group mb-4">
                        <div class="card-header rfa-group-header px-3 py-2">
                            <h3 class="card-title rfa-group-title">
                                <span class="rfa-icon-box rfa-icon-emerald mr-2"><i class="fas fa-stream"></i></span>
                                Workflow & Status
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered rfa-grid mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 20%;">Status</th>
                                            <td colspan="3">
                                                <span class="badge rfa-badge-status px-3 py-1">
                                                    <i class="fas fa-circle mr-1" style="font-size: 0.5rem; vertical-align: middle;"></i>{{ $item_detail->status ?? '—' }}  
                                                </span>
                                                @if($item_detail->status =='resume') <span style="color:#15803d">Running , Artist Working</span>
                                                 @elseif($item_detail->status =='pause') <span style="color:orange">Paused </span>
                                                @endif
                                            </td>
                                        </tr>
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                          <!-- Artist -->
                    <div class="card rfa-group mb-4">
                        <div class="card-header rfa-group-header px-3 py-2">
                            <h3 class="card-title rfa-group-title">
                                <span class="rfa-icon-box rfa-icon-emerald mr-2"><i class="fas fa-stream"></i></span>
                                Assigned Artist
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered rfa-grid mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 20%;">Artist</th>
                                            <td colspan="3">
                                                <span class="badge rfa-badge-status px-3 py-1">
                                                    <i class="fas fa-circle mr-1" style="font-size: 0.5rem; vertical-align: middle;"></i>
                                                    @forelse($artist as $item)
                                                        <span style="color:#1e293b">{{ $item->ArtistName }}</span>
                                                    @empty
                                                        <span>Unassigned</span>
                                                    @endforelse
                                                </span>

                                                <span class="badge rfa-badge-status px-3 py-1">
                                                    <i class="fas fa-circle mr-1" style="font-size: 0.4rem; vertical-align: middle; color:#047857"></i>
                                                    @forelse($companionArtists as $companion)
                                                        <span style="color:#047857; font-size: 12px;">{{ $companion->ArtistName }}</span>
                                                    @empty
                                                        <span>Unassigned</span>
                                                    @endforelse
                                                </span>
                                            </td>
                                        </tr>
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Notes & Remarks -->
                    <div class="card rfa-group mb-0">
                        <div class="card-header rfa-group-header px-3 py-2">
                            <h3 class="card-title rfa-group-title">
                                <span class="rfa-icon-box rfa-icon-amber mr-2"><i class="fas fa-align-left"></i></span>
                                Notes & Remarks
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered rfa-grid mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 20%;">Description</th>
                                            <td class="rfa-note-cell">{{ $item_detail->description ?? 'No notes provided.' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@stop

@section('css')
<style>

.rfa-assessment-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #fde68a;
    background-color: #fffbeb;
    color: #92400e;
    margin-bottom: 1.5rem;
}

.rfa-blink-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #d97706;
    display: inline-block;
    margin-right: 8px;
    flex-shrink: 0;
    animation: rfaBlink 1s infinite ease-in-out;
}

.rfa-blink-text {
    font-weight: 600;
    animation: rfaBlink 1.2s infinite ease-in-out;
}

/* Optional tone helpers */
.rfa-banner-info {
    border-color: #bae6fd;
    background-color: #f0f9ff;
    color: #075985;
}
.rfa-banner-info .rfa-blink-dot {
    background-color: #0284c7;
}

.rfa-banner-danger {
    border-color: #fecaca;
    background-color: #fef2f2;
    color: #991b1b;
}
.rfa-banner-danger .rfa-blink-dot {
    background-color: #dc2626;
}

@keyframes rfaBlink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.25; }
}




    .rfa-shell {
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 4px 10px -6px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .rfa-hero {
        background: linear-gradient(120deg, #ffffff 0%, #f8fafc 60%, #eef2ff 100%) !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .rfa-client-title {
        font-size: 1.55rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.025em;
    }

    .rfa-meta-text {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 500;
    }

    .rfa-tag {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.78rem;
        padding: 5px 11px;
    }

    .rfa-ghost-btn {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: all 0.15s ease;
    }

    .rfa-ghost-btn:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .rfa-action-btn {
        background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .rfa-action-btn:hover {
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.32);
    }

    .rfa-group {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: none !important;
        overflow: hidden;
    }

    .rfa-group-header {
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .rfa-group-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
    }

    .rfa-icon-box {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }

    .rfa-icon-indigo  { background-color: #e0e7ff; color: #4338ca; }
    .rfa-icon-cyan    { background-color: #cffafe; color: #0e7490; }
    .rfa-icon-emerald { background-color: #d1fae5; color: #047857; }
    .rfa-icon-amber   { background-color: #fef3c7; color: #b45309; }
    .text-indigo      { color: #4338ca; }

    .rfa-grid th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.86rem;
        padding: 11px 16px;
        border-color: #e2e8f0;
        vertical-align: middle;
    }

    .rfa-grid td {
        background-color: #ffffff;
        color: #0f172a;
        font-size: 0.93rem;
        padding: 11px 16px;
        border-color: #e2e8f0;
        vertical-align: middle;
        transition: background-color 0.12s ease;
    }

    .rfa-grid tbody tr:hover td {
        background-color: #f8fafc;
    }

    .rfa-strong {
        font-weight: 600;
        color: #0f172a;
    }

    .rfa-code-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.85rem;
        font-weight: 600;
        color: #3730a3;
        background-color: #eef2ff;
        padding: 2px 8px;
        border-radius: 6px;
    }

    .rfa-link {
        color: #2563eb;
        font-weight: 600;
    }

    .rfa-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .rfa-badge-cyan {
        background-color: #ecfeff;
        color: #0e7490;
        border: 1px solid #a5f3fc;
        border-radius: 999px;
        font-weight: 600;
    }

    .rfa-badge-status {
        background-color: #eef2ff;
        color: #3730a3;
        border: 1px solid #c7d2fe;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.84rem;
    }

    .rfa-badge-yes {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
        border-radius: 999px;
        font-weight: 600;
    }

    .rfa-badge-no {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        font-weight: 600;
    }

    .rfa-note-cell {
        white-space: pre-line;
        line-height: 1.6;
    }

    @media print {
        .btn, .main-header, .main-sidebar {
            display: none !important;
        }
        .rfa-shell {
            box-shadow: none !important;
            border: 1px solid #e2e8f0 !important;
        }
    }
</style>
@stop

@section('js')
        @include('partials.modal.supplied_file_verification') 
        
         @include('partials.modal.supplied_file_verification_no_item_code')
<script>
        // Live clock
    const $timeEl = $('#live-time');
    const $dateEl = $('#live-date');

    function updateClock() {
        const now = new Date();

        $timeEl.text(now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        }));

        $dateEl.text(now.toLocaleDateString('en-US', {
            weekday: 'long',
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        }));
    }

    updateClock();
    setInterval(updateClock, 1000);
$(document).on('click', '.btn-traffic-verify', function() {
    let $btn = $(this);

    console.log($btn);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Verifying',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Start Verification?',
        html: `Are you sure you want to start verifying <strong>${payload.rfa_reference}</strong> for <strong>${payload.client_name}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, start verify!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Verifying.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

$(document).on('click', '.btn-traffic-verified', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Verified',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Finish Verification?',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Verifying.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

//traffic for revision file link 
$(document).on('click', '.btn-traffic-for-revision', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'For Revision',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'For revision',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to For Revision.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

//traffic proof reading the artwork by artist
$(document).on('click', '.btn-traffic-proof_reading', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'ProofReading ',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'ProofReading',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Proof Reading.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

$(document).on('click', '.btn-traffic-done-proof_reading', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'ProofRead Approved',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'ProofRead Approved',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Proof Reading.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});


$(document).on('click', '.btn-traffic-for-revision-artist', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'For Artwork Revision',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'For Artwork Revision',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/traffic_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Proof Reading.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

$(document).on('click', '.btn-ao-submit-to-client', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Submit To Client',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Submit To Client',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/ao_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Submit to client.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

$(document).on('click', '.btn-ao-waiting-for-client-approval', function() {
    let $btn = $(this);
    // console.log($btn.data('rfa-reference'));
    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Awaiting For Client Approval',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'For Client Approval',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/ao_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Awaiting For Client Approval.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});

$(document).on('click', '.btn-ao-good-to-print', function() {
    let $btn = $(this);
    // console.log($btn.data('rfa-reference'));
    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'Good To Print',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Good To Print',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/ao_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to Good To Print.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});


//ao for revision artwork
$(document).on('click', '.btn-ao-for-rework-artist', function() {
    let $btn = $(this);

    // 1. Grab the data attributes from the clicked button
    let payload = {
        status: 'For Rework',
        id: $btn.data('id'),
        rfa_reference: $btn.data('rfa-reference'),
        item_code: $btn.data('item-code'),
        item_desc: $btn.data('item-desc'),
        client_name: $btn.data('client-name')
    };

    // 2. Show SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Send back to GD For Rework',
        html: ``,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12', // Matches Bootstrap btn-warning
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        // 3. Only run AJAX if the user clicked "Yes"
        if (result.isConfirmed) {
            $.ajax({
                url: "/ao_update-supplied-status",
                type: "POST",
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // beforeSend: function() {
                //     $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
                // }
            })
            .done(function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message || 'Status updated to For Rework.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "/getArtworkFileDetail/" + payload.rfa_reference;
                });

                // Reload DataTable while keeping current pagination
                // $('#yourDataTableId').DataTable().ajax.reload(null, false);
            })
            .fail(function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to update status.',
                    icon: 'error'
                });

                // Restore button on failure
                $btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Start Verify');
            });
        }
    });
});
//show supplied file verificaiton modal //for gd super visor
$('.btn-assess').on('click',  function () {
    var recordId = $(this).data('rfareference'); // rfa reference number

    Swal.fire({
        title: 'Start Assessment?',
        text: 'Do you want to start to assess this item?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, start assessing',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        // 1. CLEAR PREVIOUS DATA
        $('#verificationModal_no_item_code').find('form').trigger('reset');
        $('#item_code_label_no_item_code').text('');
        $('#rfa_reference_label_no_item_code').text('');
        $('#modal_file_link').attr('href', '#').addClass('d-none');

        // 2. Show modal
        $('#verificationModal_no_item_code').modal('show');

        // 3. Save to logs AND fetch record data
        $.ajax({
            url: "/suppliedVerifiedNoItemCode/" + recordId,
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log(response);
                if (!response.data) {
                    $('#verificationModal_no_item_code').modal('hide');
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Data Found',
                        text: 'No details were found for this record.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Populate text labels and inputs
                $('#item_code_label_no_item_code').text(response.data.item_code);
                $('#rfa_reference_label_no_item_code').text(response.data.rfa_reference);
                $('#rfa_reference_no_item_code').val(response.data.rfa_reference);
                $('#verify_file_id_no_item_code').val(recordId);
                $('#item_code_no_item_code').val(response.data.item_code);
                $('#client_no_item_code').val(response.data.client_name);
                $('#spread_h_no_item_code').val(response.data.spread_h);
                $('#spread_w_no_item_code').val(response.data.spread_w);
                $('#spread_l_no_item_code').val(response.data.spread_l);
                $('#folded_h_no_item_code').val(response.data.spread_h);
                $('#folded_w_no_item_code').val(response.data.spread_w);
                $('#folded_l_no_item_code').val(response.data.spread_l);
                $('#default_color_text_no_item_code').val(response.data.colors);
                $('#application_no_item_code').val(response.data.application);

                $('input[name="file_source_no_item_code"]').prop('checked', false);
                $(`input[name="file_source_no_item_code"][value="${response.data.file_source}"]`).prop('checked', true);

                $('input[name="color_no_item_code"]').prop('checked', false);
                $(`input[name="color_no_item_code"][value="${response.data.colors}"]`).prop('checked', true);

                $('#number_of_colors_no_item_code').val(response.data.num_of_colors);

                $('input[name="text_specs_no_item_code"]').prop('checked', false);
                $(`input[name="text_specs_no_item_code"][value="${response.data.text_specs}"]`).prop('checked', true);

                $('#file_link_no_item_code').val(response.data.file_link);
                $('#text_specs_no_item_code').val(response.data.text_specs);
                $('#item_description_no_item_code').val(response.data.file_info);

                let imageTypes = response.data.image_type;
                if (typeof imageTypes === 'string') {
                    try { imageTypes = JSON.parse(imageTypes); } catch (e) { imageTypes = []; }
                }

                $('input[name="image_type_no_item_code[]"]').prop('checked', false);
                if (Array.isArray(imageTypes)) {
                    imageTypes.forEach((type) => {
                        $(`input[name="image_type_no_item_code[]"][value="${type}"]`).prop('checked', true);
                    });
                }

                const fileLink = response.data.file_link || response.file_link;
                if (fileLink) {
                    $('#modal_file_link').attr('href', fileLink).removeClass('d-none');
                } else {
                    $('#modal_file_link').addClass('d-none');
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Assessment started & details loaded!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            },
            error: function (xhr, status, error) {
                console.error("Failed to fetch full record:", error);
                $('#verificationModal_no_item_code').modal('hide');
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'Could not load details. Please Assess First!',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
})

//show supplied file verificaiton modal //for gd super visor
$('.btn-assess-with-item-code').on('click',  function () {
    var recordId = $(this).data('rfareference'); // rfa reference number
    
    Swal.fire({
        title: 'Start Assessment?',
        text: 'Do you want to start to assess this item?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, start assessing',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        // 1. CLEAR PREVIOUS DATA
        $('#verificationModal_no_item_code').find('form').trigger('reset');
        $('#item_code_label_no_item_code').text('');
        $('#rfa_reference_label_no_item_code').text('');
        $('#modal_file_link').attr('href', '#').addClass('d-none');

        // 2. Show modal
        $('#verificationModal').modal('show');
      
        // 3. Save to logs AND fetch record data
        $.ajax({
            url: "/gd_suppliedVerified/" + recordId,
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log(response);
                if (!response.data) {
                    $('#verificationModal_no_item_code').modal('hide');
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Data Found',
                        text: 'No details were found for this record.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }
                console.log(response.data.rfa_reference);
                // Populate text labels and inputs
                $('#item_code_label').text(response.data.item_code);
                $('#rfa_reference_label').text(response.data.rfa_reference);
                $('#rfa_reference').val(response.data.rfa_reference);
                $('#verify_file_id').val(recordId);
                $('#item_code').val(response.data.item_code);
                $('#client').val(response.data.client_name);
                $('#spread_h').val(response.data.spread_h);
                $('#spread_w').val(response.data.spread_w);
                $('#spread_l').val(response.data.spread_l);
                $('#folded_h').val(response.data.spread_h);
                $('#folded_w').val(response.data.spread_w);
                $('#folded_l').val(response.data.spread_l);
                $('#default_color_text').val(response.data.colors);
                $('#application').val(response.data.application);

                $('input[name="file_source"]').prop('checked', false);
                $(`input[name="file_source"][value="${response.data.file_source}"]`).prop('checked', true);

                $('input[name="color"]').prop('checked', false);
                $(`input[name="color"][value="${response.data.colors}"]`).prop('checked', true);

                $('#number_of_colors').val(response.data.num_of_colors);

                $('input[name="text_specs"]').prop('checked', false);
                $(`input[name="text_specs"][value="${response.data.text_specs}"]`).prop('checked', true);

                $('#file_link').val(response.data.file_link);
                $('#text_specs').val(response.data.text_specs);
                $('#item_description').val(response.data.file_info);

                let imageTypes = response.data.image_type;
                if (typeof imageTypes === 'string') {
                    try { imageTypes = JSON.parse(imageTypes); } catch (e) { imageTypes = []; }
                }

                $('input[name="image_type[]"]').prop('checked', false);
                if (Array.isArray(imageTypes)) {
                    imageTypes.forEach((type) => {
                        $(`input[name="image_type[]"][value="${type}"]`).prop('checked', true);
                    });
                }

                const fileLink = response.data.file_link || response.file_link;
                if (fileLink) {
                    $('#modal_file_link').attr('href', fileLink).removeClass('d-none');
                } else {
                    $('#modal_file_link').addClass('d-none');
                }
               
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Assessment started & details loaded!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            },
            error: function (xhr, status, error) {
                console.error("Failed to fetch full record:", error);
                $('#verificationModal').modal('hide');
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'Could not load details. Please Assess First!',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
})

$('.btn-reassess-with-item-code').on('click',  function () {
    var recordId = $(this).data('rfareference'); // rfa reference number

    Swal.fire({
        title: 'Start Re-Assessment?',
        text: 'Do you want to start to Re-assess this item?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, start re-assessing',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        // 1. CLEAR PREVIOUS DATA
        $('#verificationModal_no_item_code').find('form').trigger('reset');
        $('#item_code_label_no_item_code').text('');
        $('#rfa_reference_label_no_item_code').text('');
        $('#modal_file_link').attr('href', '#').addClass('d-none');

        // 2. Show modal
        $('#verificationModal_no_item_code').modal('show');

        // 3. Save to logs AND fetch record data
        $.ajax({
            url: "/gd_suppliedVerified/" + recordId,
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log(response);
                if (!response.data) {
                    $('#verificationModal_no_item_code').modal('hide');
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Data Found',
                        text: 'No details were found for this record.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Populate text labels and inputs
                $('#item_code_label_no_item_code').text(response.data.item_code);
                $('#rfa_reference_label_no_item_code').text(response.data.rfa_reference);
                $('#rfa_reference_no_item_code').val(response.data.rfa_reference);
                $('#verify_file_id_no_item_code').val(recordId);
                $('#item_code_no_item_code').val(response.data.item_code);
                $('#client_no_item_code').val(response.data.client_name);
                $('#spread_h_no_item_code').val(response.data.spread_h);
                $('#spread_w_no_item_code').val(response.data.spread_w);
                $('#spread_l_no_item_code').val(response.data.spread_l);
                $('#folded_h_no_item_code').val(response.data.spread_h);
                $('#folded_w_no_item_code').val(response.data.spread_w);
                $('#folded_l_no_item_code').val(response.data.spread_l);
                $('#default_color_text_no_item_code').val(response.data.colors);
                $('#application_no_item_code').val(response.data.application);

                $('input[name="file_source_no_item_code"]').prop('checked', false);
                $(`input[name="file_source_no_item_code"][value="${response.data.file_source}"]`).prop('checked', true);

                $('input[name="color_no_item_code"]').prop('checked', false);
                $(`input[name="color_no_item_code"][value="${response.data.colors}"]`).prop('checked', true);

                $('#number_of_colors_no_item_code').val(response.data.num_of_colors);

                $('input[name="text_specs_no_item_code"]').prop('checked', false);
                $(`input[name="text_specs_no_item_code"][value="${response.data.text_specs}"]`).prop('checked', true);

                $('#file_link_no_item_code').val(response.data.file_link);
                $('#text_specs_no_item_code').val(response.data.text_specs);
                $('#item_description_no_item_code').val(response.data.file_info);

                let imageTypes = response.data.image_type;
                if (typeof imageTypes === 'string') {
                    try { imageTypes = JSON.parse(imageTypes); } catch (e) { imageTypes = []; }
                }

                $('input[name="image_type_no_item_code[]"]').prop('checked', false);
                if (Array.isArray(imageTypes)) {
                    imageTypes.forEach((type) => {
                        $(`input[name="image_type_no_item_code[]"][value="${type}"]`).prop('checked', true);
                    });
                }

                const fileLink = response.data.file_link || response.file_link;
                if (fileLink) {
                    $('#modal_file_link').attr('href', fileLink).removeClass('d-none');
                } else {
                    $('#modal_file_link').addClass('d-none');
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Assessment started & details loaded!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            },
            error: function (xhr, status, error) {
                console.error("Failed to fetch full record:", error);
                $('#verificationModal_no_item_code').modal('hide');
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'Could not load details. Please Assess First!',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
})




////// status

document.addEventListener('DOMContentLoaded', function () {
    const statusDiv = document.getElementById('liveActionStatusDiv');
    const statusText = document.getElementById('liveActionStatusText');
    const metaText = document.getElementById('liveActionMetaText');

    if (!statusDiv || !statusText) return;

    const buttonConfig = {
        // Admin buttons
        'btn-ao-submit-to-client': {
            label: 'Submitting to Client...',
            meta: 'Admin action in progress',
            tone: 'info'
        },
        'btn-ao-waiting-for-client-approval': {
            label: 'Awaiting Client Approval...',
            meta: 'Pending client response',
            tone: 'warning'
        },
        'btn-ao-for-rework-artist': {
            label: 'Sending For Rework...',
            meta: 'Returned for artist rework',
            tone: 'danger'
        },
        'btn-ao-good-to-print': {
            label: 'Marking as Good To Print...',
            meta: 'Finalizing print approval',
            tone: 'info'
        },

        // Traffic buttons
        'btn-traffic-verify': {
            label: 'On Going Verification...',
            meta: 'Traffic verifying file',
            tone: 'warning'
        },
        'btn-traffic-verified': {
            label: 'Completing Verification...',
            meta: 'Marking file as verified',
            tone: 'info'
        },
        'btn-traffic-for-revision': {
            label: 'Sending For Revision...',
            meta: 'Traffic revision requested',
            tone: 'danger'
        },
        'btn-traffic-proof_reading': {
            label: 'On Going Proof Reading...',
            meta: 'Traffic proof reading in progress',
            tone: 'info'
        },
        'btn-traffic-done-proof_reading': {
            label: 'Completing Proof Reading...',
            meta: 'Finalizing proof reading',
            tone: 'info'
        },
        'btn-traffic-for-revision-artist': {
            label: 'Sending For Revision / Re-work...',
            meta: 'Returned to artist for revision',
            tone: 'danger'
        },

        // Artist buttons
        'btn-artist-start-artwork': {
            label: 'On Going Artwork Review...',
            meta: 'Artist reviewing artwork',
            tone: 'info'
        },

        // Supervisor buttons
        'btn-done': {
            label: 'Marking as Done...',
            meta: 'Supervisor completing step',
            tone: 'info'
        },
        'btn-reassess-with-item-code': {
            label: 'On Going Re-Assessment...',
            meta: 'Supervisor re-assessing item',
            tone: 'warning'
        },
        'btn-assess-with-item-code': {
            label: 'On Going Assessment...',
            meta: 'Supervisor assessing item',
            tone: 'warning'
        },
        'btn-assess': {
            label: 'On Going Assessment...',
            meta: 'Supervisor starting assessment',
            tone: 'warning'
        }
    };

    const allButtonSelectors = Object.keys(buttonConfig)
        .map(cls => '.' + cls)
        .join(', ');

    document.querySelectorAll(allButtonSelectors).forEach(function (btn) {
        btn.addEventListener('click', function () {
            const matchedClass = Object.keys(buttonConfig).find(cls => btn.classList.contains(cls));
            const config = matchedClass ? buttonConfig[matchedClass] : null;
            const fallbackLabel = btn.textContent.trim() || 'Processing...';

            statusDiv.classList.remove('d-none', 'rfa-banner-info', 'rfa-banner-danger');
            if (config && config.tone === 'info') {
                statusDiv.classList.add('rfa-banner-info');
            } else if (config && config.tone === 'danger') {
                statusDiv.classList.add('rfa-banner-danger');
            }

            statusText.textContent = config ? config.label : fallbackLabel;

            if (metaText) {
                const ref = btn.dataset.rfaReference || btn.dataset.rfareference || '';
                metaText.textContent = config
                    ? (ref ? `${config.meta} (${ref})` : config.meta)
                    : 'Action triggered just now';
            }
        });
    });
});

</script>
@endsection