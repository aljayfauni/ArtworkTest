
function initFileSendTable(tableId = '#FileSendTable', ajaxUrl = '') {
    // var table = $(tableId).DataTable({
    //     responsive: true,
    //     lengthChange: true,
    //     autoWidth: false,
    //     serverSide: true,
    //     processing: true,
    //     order: [[5, 'desc']],
    //     dom: '<"row p-3 align-items-center"<"col-md-6"l><"col-md-6"f>>' +
    //          '<"row"<"col-md-12"tr>>' +
    //          '<"row p-3 align-items-center"<"col-md-5"i><"col-md-7"p>>',
    //     language: {
    //         search: "_INPUT_",
    //         searchPlaceholder: "Search records...",
    //         lengthMenu: "Show _MENU_ entries",
    //         processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>'
    //     },
    //     ajax: {
    //         url: ajaxUrl,
    //         type: 'GET'
    //     },
    //     columns: [
    //         { 
    //             data: 'item_code',
    //             render: function(data) {
    //                 return '<span class="font-weight-bold">' + (data || '') + '</span>';
    //             }
    //         },
    //           { data: 'rfa_reference' },
    //         { data: 'ao_name' },
    //         // { data: 'from_email' },
    //         // { data: 'to_email' },
    //         { 
    //             data: 'file_link',
    //             render: function(data) {
    //                 if (!data) return '<span class="text-muted">No Link</span>';
    //                 return '<a href="' + data + '" target="_blank" class="btn btn-xs btn-outline-primary">' +
    //                            '<i class="fas fa-external-link-alt mr-1"></i> View Link' +
    //                        '</a>';
    //             }
    //         },
    //         { data: 'created_at' },
    //         { 
    //             data: 'status',
    //             render: function(data) {
    //                 if (!data) return '';
    //                 var statusLower = data.toString().toLowerCase();
    //                 var badgeClass = 'badge-secondary';
    //                 var iconClass = 'fa-info-circle';

    //                 if (statusLower.includes('in progress') || statusLower.includes('active')) {
    //                     badgeClass = 'badge-success pulse-animation';
    //                     iconClass = 'fa-play';
    //                 } else if (statusLower.includes('pending') || statusLower.includes('waiting')) {
    //                     badgeClass = 'badge-warning';
    //                     iconClass = 'fa-clock';
    //                 } else if (statusLower.includes('completed') || statusLower.includes('done')) {
    //                     badgeClass = 'badge-secondary';
    //                     iconClass = 'fa-check-double';
    //                 } else if (statusLower.includes('rejected') || statusLower.includes('error')) {
    //                     badgeClass = 'badge-danger';
    //                     iconClass = 'fa-times-circle';
    //                 }

    //                 return '<span class="badge ' + badgeClass + ' p-1">' +
    //                            '<i class="fas ' + iconClass + ' mr-1"></i>' + data +
    //                        '</span>';
    //             }
    //         },
    //         {
    //             data: 'rfa_reference', 
    //             orderable: false, 
    //             searchable: false, 
    //             render: function (data, type, row) {
    //                 console.log(row.status);
    //                 var editUrl = window.artworkDetailRoute.replace(':item_id', data);
    //                 // if(row.status =="Submitted"){
    //                         return '<button type="button" class="btn btn-xs btn-info edit-btn" data-url="' + editUrl + '">' +
    //                            '<i class="fas fa-edit mr-1"></i> View' +
    //                        '</button>';
    //                 // }
    //                 //  return '';
                   
    //             }
    //         }
    //     ]
    // });

    var table = $(tableId).DataTable({
    responsive: false,    // Disables the '+' toggle icon
    scrollX: false,       // Handled cleanly by Bootstrap's .table-responsive wrapper
    autoWidth: false,     // Prevents bloated inline column widths
    lengthChange: true,
    serverSide: true,
    processing: true,
    order: [[3, 'desc']], // Updated index to 'created_at' (4th column)
    dom: '<"row p-3 align-items-center"<"col-md-6"l><"col-md-6"f>>' +
         '<"row"<"col-md-12"tr>>' +
         '<"row p-3 align-items-center"<"col-md-5"i><"col-md-7"p>>',
    language: {
        search: "_INPUT_",
        searchPlaceholder: "Search records...",
        lengthMenu: "Show _MENU_ entries",
        processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>'
    },
    ajax: {
        url: ajaxUrl,
        type: 'GET'
    },
    columns: [
        // 1. Clickable Item Code (Direct shortcut to View Details)
        { 
            data: 'item_code',
            className: 'font-weight-bold text-nowrap',
            render: function(data, type, row) {
                var editUrl = window.artworkDetailRoute.replace(':item_id', row.rfa_reference);
                return '<a href="javascript:void(0)" class="text-primary edit-btn" data-url="' + editUrl + '">' + (data || '') + '</a>';
            }
        },
        { data: 'rfa_reference', className: 'text-nowrap' },
        { data: 'ao_name' },
                {
             data: 'file_link',
             render: function(data, type, row) {
                if (!data) return '<span class="text-muted">N/A</span>';

                return `
                     <a href="${data}" 
                       class="btn btn-xs btn-outline-info file-link" 
                       data-id="${row.id}" 
                       target="_blank">
                        <i class="fas fa-external-link-alt mr-1"></i> Inspect Link
                     </a>
                 `;
            }
        },
        { data: 'created_at', className: 'text-nowrap' },

        // 5. Status Badge (Preserved your custom icons & pulse animation)
        { 
            data: 'status',
            className: 'text-nowrap',
            render: function(data) {
                if (!data) return '';
                var statusLower = data.toString().toLowerCase();
                var badgeClass = 'badge-secondary';
                var iconClass = 'fa-info-circle';

                if (statusLower.includes('in progress') || statusLower.includes('active')) {
                    badgeClass = 'badge-success pulse-animation';
                    iconClass = 'fa-play';
                } else if (statusLower.includes('pending') || statusLower.includes('waiting')) {
                    badgeClass = 'badge-warning';
                    iconClass = 'fa-clock';
                } else if (statusLower.includes('completed') || statusLower.includes('done')) {
                    badgeClass = 'badge-secondary';
                    iconClass = 'fa-check-double';
                } else if (statusLower.includes('rejected') || statusLower.includes('error')) {
                    badgeClass = 'badge-danger';
                    iconClass = 'fa-times-circle';
                }

                return '<span class="badge ' + badgeClass + ' p-1">' +
                           '<i class="fas ' + iconClass + ' mr-1"></i>' + data +
                       '</span>';
            }
        },

        // 6. Unified Action Column: Review Details + Split Dropdown (View Link)
        { 
    data: 'rfa_reference', 
    orderable: false, 
    searchable: false, 
    className: 'text-right text-nowrap', 
    render: function (data, type, row) { 
        const ref = data || row.rfa_reference || row.rfa_ref || '';
        const editUrl = window.artworkDetailRoute.replace(':item_id', ref); 
        const addUrl = "{{ route('toAddItemCode', ':item_id') }}".replace(':item_id', ref);

        // Build extra dropdown items if file_link exists or item_code is missing
        let dropdownItems = '';

        if (row.file_link) {
            dropdownItems += `
                <a class="dropdown-item" href="${row.file_link}" target="_blank">
                    <i class="fas fa-external-link-alt text-info mr-2"></i> View Link
                </a>`;
        }

        // if (!row.item_code) { // Shows "Add Item Code" when item_code is null/empty
        //     dropdownItems += `
        //         <button type="button" class="dropdown-item btn-add-itemcode" data-url="${addUrl}" data-rfa="${ref}">
        //             <i class="fas fa-plus text-primary mr-2"></i> Add Item Code
        //         </button>`;
        // }

             if (!row.item_code) { // Shows "Add Item Code" when item_code is null/empty
            dropdownItems += `
                `;
        }

        // Show split dropdown if there are secondary actions
        if (dropdownItems !== '') { 
            return `
                <div class="btn-group">
                    <button type="button" class="btn btn-xs btn-primary edit-btn" data-url="${editUrl}">
                        Review Details <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-primary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false">
                        <span class="sr-only">More Actions</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-sm">
                        ${dropdownItems}
                    </div>
                </div>`;
        }

        // Otherwise show just the clean primary button
        return `
            <button type="button" class="btn btn-xs btn-primary edit-btn" data-url="${editUrl}">
                Review Details <i class="fas fa-arrow-right ml-1"></i>
            </button>`;
    } 
}

        
    ]
});


    // Row Click Confirmation
$(window).on('pageshow', function(event) {
    if (event.originalEvent.persisted || (typeof Swal !== 'undefined' && Swal.isVisible())) {
        Swal.close();
    }
});

$(tableId).on('click', '.edit-btn', function() {
    var targetUrl = $(this).data('url');

    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to open and view this artwork file record?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, proceed!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Loading...',
                text: 'Please wait while we redirect you.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });
            window.location.href = targetUrl;
        }
    });
});

    return table;
}
// $(document).on('click', '.btn-add-itemcode', function () {
//     const targetUrl = $(this).data('url');
//     const rfaRef = $(this).data('rfa');
//     // Fetch the token from the meta tag (falls back to Blade if inline)
//     const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";
// const ref = data || row.rfa_reference || row.rfa_ref || '';
// const editUrl = window.artworkDetailRoute.replace(':item_id', ref); 
// const addUrl = window.addItemCodeRoute.replace(':item_id', ref);
//     Swal.fire({
//         title: 'Add Item Code?',
//         text: 'Proceed to add an item code for RFA ' + rfaRef + '?',
//         icon: 'question',
//         showCancelButton: true,
//         confirmButtonColor: '#3085d6',
//         cancelButtonColor: '#6c757d',
//         confirmButtonText: 'Yes, proceed',
//         cancelButtonText: 'Cancel'
//     }).then((result) => {
//         if (result.isConfirmed) {
//             Swal.fire({
//                 title: 'Loading...',
//                 text: 'Logging action and redirecting...',
//                 allowOutsideClick: false,
//                 allowEscapeKey: false,
//                 didOpen: () => Swal.showLoading()
//             });

//             $.ajax({
//                 url: targetUrl,
//                 type: 'POST',
//                 dataType: 'json',
//                 data: {
//                     _token: csrfToken,
//                     rfa_reference: rfaRef
//                 },
//                 complete: function () {
//                     window.location.href = targetUrl;
//                 }
//             });
//         }
//     });
// });
