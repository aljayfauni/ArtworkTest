@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.Sweetalert2', true)
@section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true)

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between">
       
        <div class="text-muted small mt-1 mt-sm-0">
            <i class="far fa-calendar-alt mr-1"></i><span id="live-date"></span>
            <span class="mx-2">|</span>
            <i class="far fa-clock mr-1"></i><span id="live-time" class="font-weight-bold text-dark"></span>
        </div>
    </div>
@stop

@section('content')
    <div class="container-fluid pb-3">
        {{-- Card 1: All AO File Link Requests --}}
        {{-- <div class="card card-outline card-dark shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-paper-plane mr-2 text-primary"></i>All AO File Link Requests
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table id="FileSendTable" class="table table-striped table-hover text-nowrap mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Item Code</th>
                            <th>RFA Reference</th>
                            <th>Sender Name</th>
                            <th>Shared File / Link</th>
                            <th>Date Sent</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div> --}}

              {{-- Include the partial table --}}
                    @include('partials.tables.rfa_file_list', [
                        'tableId' => 'FileSendTable',
                        'title' => 'All AO File Link Requests'
                    ]) 

        {{-- Card 2: Ready For Item Code Creating Artwork --}}
        <div class="card card-outline card-warning shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-barcode mr-2 text-warning"></i>Ready For Item Code Creating Artwork
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table id="ReadyForItemCodeTable" class="table table-striped table-hover text-nowrap mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Item Code</th>
                            <th>RFA Reference</th>
                            <th>Sender Name</th>
                            {{-- <th>Shared File / Link</th> --}}
                            <th>Date Sent</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        @include('partials.modal.item_search')
    </div>
@endsection

@section('js')
@include('partials.modal.ao.add_item_code')
<script src="{{ asset('js/file-send-table.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
window.artworkDetailRoute = "{{ route('getArtworkFileDetail', ':item_id') }}";
$(document).ready(function () {
    const csrfToken = '{{ csrf_token() }}';

   initFileSendTable('#FileSendTable', "{{ route('FileSendShowAll') }}");
    // ---------------------------------------------------------
    // TOAST & SESSION ALERTS
    // ---------------------------------------------------------
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
    });

    @if (\Session::has('success'))
        Toast.fire({
            icon: 'success',
            title: @json(\Session::get('success'))
        });
    @endif

    @if (\Session::has('error'))
        Toast.fire({
            icon: 'error',
            title: @json(\Session::get('error'))
        });
    @endif

    // ---------------------------------------------------------
    // SELECT2 INITIALIZATION
    // ---------------------------------------------------------
    if ($('#employee_email').length) {
        $('#employee_email').select2({
            tags: true,
            tokenSeparators: [',', ' '],
            placeholder: "Search list or type custom email...",
            allowClear: true,
            createTag: function (params) {
                const term = $.trim(params.term);
                if (!term || term.toUpperCase() === 'INTERNAL_NOTE') {
                    return null;
                }
                return {
                    id: term,
                    text: term,
                    newTag: true
                };
            }
        });
    }

    if ($('#select-tag').length) {
        $('#select-tag').select2({
            placeholder: 'Search for an item...',
            allowClear: true
        });
    }

    // ---------------------------------------------------------
    // REUSABLE HELPERS
    // ---------------------------------------------------------
    function renderFileLink(data) {
        if (!data) {
            return '<span class="text-muted font-italic">No Link</span>';
        }
        return '<a href="' + data + '" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-primary">' +
               '<i class="fas fa-external-link-alt mr-1"></i>View Link</a>';
    }

    function renderStatusBadge(data) {
        if (!data) {
            return '<span class="badge badge-light border">N/A</span>';
        }

        const statusLower = data.toString().toLowerCase();
        let badgeClass = 'badge-secondary';
        let iconClass = 'fa-info-circle';

        if (statusLower.includes('in progress') || statusLower.includes('active')) {
            badgeClass = 'badge-success';
            iconClass = 'fa-play';
        } else if (statusLower.includes('pending') || statusLower.includes('waiting') || statusLower.includes('for item code creation')) {
            badgeClass = 'badge-warning';
            iconClass = 'fa-clock';
        } else if (statusLower.includes('completed') || statusLower.includes('done') || statusLower.includes('submitted')) {
            badgeClass = 'badge-info';
            iconClass = 'fa-check-circle';
        } else if (statusLower.includes('rejected') || statusLower.includes('error') || statusLower.includes('cancelled')) {
            badgeClass = 'badge-danger';
            iconClass = 'fa-times-circle';
        }

        return '<span class="badge ' + badgeClass + ' px-2 py-1">' +
               '<i class="fas ' + iconClass + ' mr-1"></i>' + data + '</span>';
    }

    const commonTableConfig = {
        responsive: true,
        lengthChange: true,
        autoWidth: false,
        serverSide: true,
        processing: true,
        order: [[4, 'desc']],
        dom: '<"row px-3 pt-3 pb-2 align-items-center"<"col-sm-6"l><"col-sm-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row px-3 pt-2 pb-3 align-items-center"<"col-sm-5"i><"col-sm-7"p>>',
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records...",
            lengthMenu: "Show _MENU_ entries",
            processing: '<div class="spinner-border spinner-border-sm text-primary mr-2" role="status"></div>Loading...'
        }
    };

    // ---------------------------------------------------------
    // DATATABLE 1: ALL AO FILE LINK REQUESTS
    // ---------------------------------------------------------
    // const fileSendTable = $('#FileSendTable').DataTable($.extend({}, commonTableConfig, {
    //     ajax: {
    //         url: "{{ route('FileSendShowAll') }}",
    //         type: 'GET'
    //     },
    //     columns: [
    //         {
    //             data: 'item_code',
    //             render: function (data) {
    //                 return data
    //                     ? '<span class="font-weight-bold text-dark">' + data + '</span>'
    //                     : '<span class="text-muted">-</span>';
    //             }
    //         },
    //         { data: 'rfa_reference' },
    //         { data: 'ao_name' },
    //         { data: 'file_link', render: renderFileLink },
    //         { data: 'created_at' },
    //         { data: 'status', render: renderStatusBadge },
    //         {
    //             data: 'rfa_reference',
    //             orderable: false,
    //             searchable: false,
    //             className: 'text-right',
    //             render: function (data, type, row) {
    //                 // if (row.status === 'Submitted') {
    //                     const editUrl = "{{ route('getArtworkFileDetail', ':item_id') }}".replace(':item_id', data);
    //                     return '<button type="button" class="btn btn-xs btn-info edit-btn" data-url="' + editUrl + '">' +
    //                            '<i class="fas fa-eye mr-1"></i>View</button>';
    //                 // }
    //                 // return '<span class="text-muted small">-</span>';
    //             }
    //         }
    //     ]
    // }));

    // ---------------------------------------------------------
    // DATATABLE 2: READY FOR ITEM CODE CREATION
    // ---------------------------------------------------------
    // const readyForItemCodeTable = $('#ReadyForItemCodeTable').DataTable($.extend({}, commonTableConfig, {
    //     ajax: {
    //         url: "{{ route('showAllReadyForItemCode') }}",
    //         type: 'GET'
    //     },
    //     columns: [
    //         {
    //             data: 'item_code',
    //             render: function (data) {
    //                 return data
    //                     ? '<span class="font-weight-bold text-dark">' + data + '</span>'
    //                     : '<span class="text-muted font-italic">Pending</span>';
    //             }
    //         },
    //         { data: 'rfa_ref' },
    //         { data: 'ao_name' },
    //         { data: 'file_link', render: renderFileLink },
    //         { data: 'created_at' },
    //         { data: 'status', render: renderStatusBadge },
    //         {
    //             data: 'rfa_reference',
    //             orderable: false,
    //             searchable: false,
    //             className: 'text-right',
    //             render: function (data, type, row) {
    //                 const ref = row.rfa_reference || row.rfa_ref || '';
    //                 const addUrl = "{{ route('toAddItemCode', ':item_id') }}".replace(':item_id', ref);

    //                 if(row.item_code==null){
    //                         return '';
    //                 }
    //                 else{
    //                     return '<button type="button" class="btn btn-xs btn-primary btn-add-itemcode" ' +
    //                         'data-url="' + addUrl + '" data-rfa="' + ref + '">' +
    //                         '<i class="fas fa-plus mr-1"></i>Add Item Code</button>';
    //                 }

                    
    //             }
    //         }
    //     ]
    // }));

    const readyForItemCodeTable = $('#ReadyForItemCodeTable').DataTable($.extend({}, commonTableConfig, {
    responsive: false,    // Overrides commonTableConfig so '+' button never appears
    scrollX: false,       // Handled cleanly by Bootstrap's .table-responsive wrapper
    autoWidth: false,     // Prevents bloated inline widths
    order: [[3, 'desc']], // Adjusted index to 'created_at' (4th column)
    ajax: {
        url: "{{ route('showAllReadyForItemCode') }}",
        type: 'GET'
    },
    columns: [
        // 1. Item Code (Shows 'Pending' if empty)
        {
            data: 'item_code',
            className: 'text-nowrap',
            render: function (data) {
                return data
                    ? '<span class="font-weight-bold text-dark">' + data + '</span>'
                    : '<span class="text-muted font-italic">Pending</span>';
            }
        },
        { data: 'rfa_ref', className: 'text-nowrap' },
        { data: 'ao_name' },
        { data: 'created_at', className: 'text-nowrap' },
        { data: 'status', className: 'text-nowrap', render: renderStatusBadge },

        // 6. Unified Action Column: Add Item Code + Split Dropdown (Inspect Link)
        {
            data: 'rfa_reference',
            orderable: false,
            searchable: false,
            className: 'text-right text-nowrap',
            render: function (data, type, row) {
                const ref = row.rfa_reference || row.rfa_ref || '';
                const addUrl = "{{ route('toAddItemCode', ':item_id') }}".replace(':item_id', ref);

                // Preserved your exact condition (if item_code == null, hide Add Item Code button)
                const canAddItemCode = row.item_code != null;

                // Case 1: Both Add Item Code & File Link exist -> Split Dropdown
                if (canAddItemCode && row.file_link) {
                    return `
                        <div class="btn-group">
                            <button type="button" class="btn btn-xs btn-primary btn-add-itemcode" data-url="${addUrl}" data-rfa="${ref}">
                                <i class="fas fa-plus mr-1"></i> Add Item Code
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-primary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false">
                                <span class="sr-only">More Actions</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-sm">
                                <a class="dropdown-item file-link" href="${row.file_link}" data-id="${row.id}" target="_blank">
                                    <i class="fas fa-external-link-alt text-info mr-2"></i> Inspect Link
                                </a>
                            </div>
                        </div>
                    `;
                }

                // Case 2: Only Add Item Code is available
                if (canAddItemCode) {
                    return `
                        <button type="button" class="btn btn-xs btn-primary btn-add-itemcode" data-url="${addUrl}" data-rfa="${ref}">
                            <i class="fas fa-plus mr-1"></i> Add Item Code
                        </button>
                    `;
                }

                // Case 3: Add Item Code is hidden, but File Link exists
                if (row.file_link) {
                    return `
                        <a href="${row.file_link}" class="btn btn-xs btn-outline-info file-link" data-id="${row.id}" target="_blank">
                            <i class="fas fa-external-link-alt mr-1"></i> Inspect Link
                        </a>
                    `;
                }

                return '';
            }
        }
    ]
}));


    // ---------------------------------------------------------
    // OPTIONAL TABLES (INITIALIZED ONLY IF PRESENT IN DOM)
    // ---------------------------------------------------------
    let usersTimelineTable = null;
    if ($('#UsersTable1').length) {
        usersTimelineTable = $('#UsersTable1').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            serverSide: true,
            processing: true,
            ajax: {
                url: "{{ route('timeline.showAll') }}",
                type: 'GET'
            },
            columns: [
                { data: 'id' },
                { data: 'user_id' },
                { data: 'item_code' },
                { data: 'start_time' },
                { data: 'stop_time' },
                { data: 'status' }
            ],
            drawCallback: function () {
                const $container = $('#timelineContainer');
                if (!$container.length) return;

                const data = this.api().rows({ page: 'current' }).data();
                $container.empty();

                if (!data.length) {
                    $container.html('<div class="text-center p-4 text-muted"><i class="fas fa-info-circle mr-1"></i>No timeline records found.</div>');
                    return;
                }

                data.each(function (row) {
                    let statusClass = 'bg-secondary';
                    let statusIcon = 'fa-clock';
                    const statusLower = row.status ? row.status.toLowerCase() : '';

                    if (['completed', 'success', 'active'].includes(statusLower)) {
                        statusClass = 'bg-success';
                        statusIcon = 'fa-check';
                    } else if (['for item code creation', 'in progress', 'pending'].includes(statusLower)) {
                        statusClass = 'bg-warning';
                        statusIcon = 'fa-spinner fa-spin';
                    } else if (['failed', 'cancelled'].includes(statusLower)) {
                        statusClass = 'bg-danger';
                        statusIcon = 'fa-times';
                    }

                    $container.append(`
                        <div>
                            <i class="fas ${statusIcon} ${statusClass}"></i>
                            <div class="timeline-item shadow-sm">
                                <span class="time"><i class="far fa-clock"></i> ${row.start_time || 'N/A'}</span>
                                <h3 class="timeline-header">
                                    <a href="#">User ID: ${row.user_id}</a> updated item <strong>#${row.item_code}</strong>
                                </h3>
                                <div class="timeline-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <strong>Start Time:</strong> ${row.start_time || 'N/A'}<br>
                                            <strong>Stop Time:</strong> ${row.stop_time || 'N/A'}
                                        </div>
                                        <div class="col-sm-6">
                                            <strong>Item Code:</strong> <code>${row.item_code}</code><br>
                                            <strong>Status:</strong> <span class="badge ${statusClass}">${row.status}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="timeline-footer">
                                    <span class="badge badge-light border">ID: #${row.id}</span>
                                </div>
                            </div>
                        </div>
                    `);
                });

                $container.append('<div><i class="far fa-clock bg-gray"></i></div>');
            }
        });
    }

    let aoApprovalTable = null;
    if ($('#aoApprovalTableBody').length) {
        aoApprovalTable = $('#aoApprovalTableBody').DataTable($.extend({}, commonTableConfig, {
            ajax: {
                url: "{{ route('FileSendShowAll') }}",
                type: 'GET'
            },
            columns: [
                {
                    data: 'item_code',
                    render: function (data) {
                        return '<span class="font-weight-bold">' + (data || '-') + '</span>';
                    }
                },
                { data: 'ao_name' },
                { data: 'from_email' },
                { data: 'to_email' },
                { data: 'file_link', render: renderFileLink },
                { data: 'created_at' },
                { data: 'status', render: renderStatusBadge },
                {
                    data: 'item_id',
                    orderable: false,
                    searchable: false,
                    className: 'text-right',
                    render: function (data) {
                        const editUrl = "{{ route('getArtworkFileDetail', ':item_id') }}".replace(':item_id', data);
                        return '<button type="button" class="btn btn-xs btn-info edit-btn" data-url="' + editUrl + '">' +
                               '<i class="fas fa-edit mr-1"></i>Edit</button>';
                    }
                }
            ]
        }));
    }

    // ---------------------------------------------------------
    // ACTION HANDLERS
    // ---------------------------------------------------------
    $(document).on('click', '.edit-btn', function () {
        const targetUrl = $(this).data('url');

        Swal.fire({
            title: 'Open Artwork Record?',
            text: 'Do you want to view this artwork file record?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, proceed',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Loading...',
                    text: 'Redirecting you now.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });
                window.location.href = targetUrl;
            }
        });
    });

    $(document).on('click', '.btn-add-itemcode', function () {
      
        const targetUrl = $(this).data('url');
        const rfaRef = $(this).data('rfa');

        Swal.fire({
            title: 'Add Item Code?',
            text: 'Proceed to add an item code for RFA ' + rfaRef + '?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, proceed',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Loading...',
                    text: 'Logging action and redirecting...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: targetUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: csrfToken,
                        rfa_reference: rfaRef
                    },
                    complete: function () {
                        window.location.href = targetUrl;
                    }
                });
            }
        });
    });

    function handleTimerAction(buttonSelector, url, confirmTitle) {
        $(document).on('click', buttonSelector, function () {
            const selectedId = $('#select-tag').val();
            if (!selectedId) {
                Toast.fire({ icon: 'error', title: 'Please select an item first!' });
                return;
            }

            Swal.fire({
                title: confirmTitle,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: csrfToken,
                            id: selectedId
                        },
                        success: function (response) {
                            if (response.success) {
                                Toast.fire({ icon: 'success', title: response.success });
                                const $count = $('#total-start-count');
                                const currentCount = parseInt($count.text(), 10) || 0;
                                if ($count.length && currentCount > 0) {
                                    $count.text(currentCount - 1);
                                }
                            } else if (response.error) {
                                Toast.fire({ icon: 'error', title: response.error });
                            }
                        },
                        error: function () {
                            Toast.fire({ icon: 'error', title: 'Request failed. Please try again.' });
                        }
                    });
                }
            });
        });
    }

    handleTimerAction('#btn_start_time', '/timeStart', 'Are you sure you want to start this?');
    handleTimerAction('#btn_stop_time', '/timeStop', 'Are you sure you want to stop this?');

    window.showMOSearch = function () {
        $('#SearchMOModal').modal('show');
    };

    window.search = function () {
        const query = $('#search').val() || '';
        fileSendTable.search(query).draw();
        readyForItemCodeTable.search(query).draw();
        if (aoApprovalTable) aoApprovalTable.search(query).draw();
        if (usersTimelineTable) usersTimelineTable.search(query).draw();
    };

    // Prevent stuck SweetAlert loader when navigating back via browser cache
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            if (typeof Swal !== 'undefined' && Swal.isVisible()) {
                Swal.close();
            }
        }
    });
});

// Live Date & Clock
$(function () {
    const $timeEl = $('#live-time');
    const $dateEl = $('#live-date');
    if (!$timeEl.length && !$dateEl.length) return;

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
});
</script>
@endsection