@extends('adminlte::page')

@section('title', 'RFA Details #' . ($item_detail->id ?? ''))

@section('content')
<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <!-- Top Action Bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                @can('is-traffic')
                    <a href="{{ route('traffic_officer.all') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Traffic List
                    </a>
                @else
                    <a href="{{ route('rfa_file_list') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="fas fa-arrow-left mr-1"></i> Back to RFA List
                    </a>
                @endcan

                <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="fas fa-print mr-1"></i> Print
                </button>
            </div>

            <!-- Main Card -->
            <div class="card shadow-sm border rfa-card">

                <!-- Header -->
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h3 class="rfa-title mb-1">
                                {{ $item_detail->client_name ?? 'RFA Details' }}
                                <span class="rfa-id">#{{ $item_detail->id ?? '—' }}</span>
                            </h3>
                            <div class="rfa-subtitle">
                                <span>Ref: <strong>{{ $item_detail->rfa_reference ?? '—' }}</strong></span>
                                <span class="mx-2">•</span>
                                <span>Status: <strong>{{ $item_detail->status ?? '—' }}</strong></span>
                                <span class="mx-2">•</span>
                                <span>MO: <strong>{{ $item_detail->mo ?? '—' }}</strong></span>
                            </div>
                        </div>

                        <div class="mt-2 mt-md-0">
                            @if(!empty($item_detail->file_link))
                                <a href="{{ $item_detail->file_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm px-3 py-2">
                                    <i class="fas fa-external-link-alt mr-1"></i> Open File Link
                                </a>
                            @else
                                <span class="text-muted" style="font-size: 0.9rem;">No File Link</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body px-4 py-4">

                    <!-- General & Order Info -->
                    <h6 class="rfa-section-heading">General & Order Info</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered rfa-table mb-0">
                            <tbody>
                                <tr>
                                    {{-- <th>Record ID</th>
                                    <td>{{ $item_detail->id ?? '—' }}</td> --}}
                                    <th>RFA Reference</th>
                                    <td>{{ $item_detail->rfa_reference ?? '—' }}</td>
                                    <th>Client Name</th>
                                    <td><strong>{{ $item_detail->client_name ?? '—' }}</strong></td>
                                </tr>
                                <tr>
                                    
                                    {{-- <th>MO Number</th>
                                    <td><strong>{{ $item_detail->mo ?? '—' }}</strong></td> --}}
                                </tr>
                                <tr>
                                    {{-- <th>Item ID</th>
                                    <td>{{ $item_detail->item_id ?? '—' }}</td> --}}
                                    <th>Item Code</th>
                                    <td><strong>{{ $item_detail->item_code ?? '—' }}</strong></td>
                                    <th>AO Name</th>
                                    <td><strong>{{ $item_detail->ao_name ?? '—' }}</strong></td>
                                </tr>
                                <tr>
                                    
                                    {{-- <th>AO User ID</th>
                                    <td>{{ $item_detail->ao_user_id ?? '—' }}</td> --}}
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
                                            <a href="{{ $item_detail->file_link }}" target="_blank" rel="noopener noreferrer">
                                                {{ $item_detail->file_link }} <i class="fas fa-external-link-alt ml-1" style="font-size: 0.8rem;"></i>
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Print & Design Specs -->
                    <h6 class="rfa-section-heading">Print & Design Specs</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered rfa-table mb-0">
                            <tbody>
                                <tr>
                                    <th>Spread Size</th>
                                    <td>{{ $item_detail->spread_size ?? '—' }}</td>
                                    <th>Folded Size</th>
                                    <td>{{ $item_detail->folded_size ?? '—' }}</td>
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
                                    <td>{{ $item_detail->image_type ?? '—' }}</td>
                                    <th>Number of Colors</th>
                                    <td>{{ $item_detail->num_of_colors ?? '0' }}</td>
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
                                    <td colspan="3">{{ $item_detail->other_specs3 ?? '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Workflow & Status -->
                    <h6 class="rfa-section-heading">Workflow & Status</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered rfa-table mb-0">
                            <tbody>
                                <tr>
                                    <th>Status</th>
                                    <td><strong>{{ $item_detail->status ?? '—' }}</strong></td>
                                    {{-- <th>Approved</th>
                                    <td>{{ $item_detail->approved ? 'Yes' : 'No' }}</td> --}}
                                </tr>
                                {{-- <tr>
                                    <th>Revision</th>
                                    <td>{{ $item_detail->revision ?? 'No' }}</td>
                                    <th>Retouching</th>
                                    <td>{{ $item_detail->retouching ?? 'No' }}</td>
                                </tr> --}}
                                <tr>
                                    <th>With LSD</th>
                                    <td>{{ $item_detail->with_lsd ? 'Yes' : 'No' }}</td>
                                    {{-- <th>Re-assigned</th>
                                    <td>{{ $item_detail->re_assigned ? 'Yes' : 'No' }}</td> --}}
                                </tr>
                                {{-- <tr>
                                    <th>Is Sent</th>
                                    <td>{{ $item_detail->is_sent ? 'Yes' : 'No' }}</td>
                                    <th>Is Opened</th>
                                    <td>{{ $item_detail->is_opened ? 'Yes' : 'No' }}</td>
                                </tr>
                                <tr>
                                    <th>Action Taken</th>
                                    <td>{{ $item_detail->action_taken ?? '—' }}</td>
                                    <th>GD Assessment</th>
                                    <td>{{ $item_detail->gd_assess ?? '—' }}</td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>

                    <!-- Routing & Assignment -->
                    {{-- <h6 class="rfa-section-heading">Routing & Assignment</h6> --}}
                    {{-- <div class="table-responsive mb-4">
                        <table class="table table-bordered rfa-table mb-0">
                            <tbody>
                                <tr>
                                    <th>From Email</th>
                                    <td class="text-break">{{ $item_detail->from_email ?? '—' }}</td>
                                    <th>To Email(s)</th>
                                    <td class="text-break">
                                        {{ $item_detail->to_email ?? '—' }}
                                        @if(!empty($selectedEmails))
                                            <div class="mt-1 text-muted" style="font-size: 0.88rem;">
                                                Assigned: {{ implode(', ', (array) $selectedEmails) }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>GD Supervisor</th>
                                    <td><strong>{{ $item_detail->assigned_to_gd_supervisor ?? '—' }}</strong></td>
                                    <th>Assigned Role ID</th>
                                    <td>{{ $item_detail->assigned_to_role_id ?? '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div> --}}

                    <!-- Notes & Remarks -->
                    <h6 class="rfa-section-heading">Notes & Remarks</h6>
                    <div class="rfa-notes mb-4">{{ $item_detail->description ?? 'No notes provided.' }}</div>

                    {{-- <!-- Audit Log -->
                    <h6 class="rfa-section-heading">Audit Log</h6>
                    <div class="table-responsive mb-0">
                        <table class="table table-bordered rfa-table mb-0">
                            <tbody>
                                <tr>
                                    <th>Created By</th>
                                    <td>{{ $item_detail->created_by ?? 'System' }}</td>
                                    <th>Created At</th>
                                    <td>{{ $item_detail->created_at ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th>Updated By</th>
                                    <td>{{ $item_detail->updated_by ?? '—' }}</td>
                                    <th>Updated At</th>
                                    <td>{{ $item_detail->updated_at ?? '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div> --}}

                </div>
            </div>

        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .rfa-card {
        border-radius: 10px;
        overflow: hidden;
    }

    .rfa-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }

    .rfa-id {
        font-size: 1rem;
        font-weight: 500;
        color: #6b7280;
        margin-left: 6px;
    }

    .rfa-subtitle {
        font-size: 0.92rem;
        color: #4b5563;
    }

    .rfa-section-heading {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #374151;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #e5e7eb;
    }

    .rfa-table th {
        width: 19%;
        background-color: #f9fafb;
        color: #374151;
        font-size: 0.92rem;
        font-weight: 600;
        padding: 10px 14px;
        border-color: #e5e7eb;
        vertical-align: middle;
    }

    .rfa-table td {
        width: 31%;
        background-color: #ffffff;
        color: #111827;
        font-size: 0.96rem;
        font-weight: 400;
        line-height: 1.45;
        padding: 10px 14px;
        border-color: #e5e7eb;
        vertical-align: middle;
    }

    .rfa-notes {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px 16px;
        font-size: 0.96rem;
        line-height: 1.6;
        color: #111827;
        white-space: pre-line;
    }

    @media print {
        .btn, .main-header, .main-sidebar {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@stop