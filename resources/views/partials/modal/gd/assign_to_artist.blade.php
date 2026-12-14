<!-- Assign Artist Modal -->
<div class="modal fade" id="assignArtistModal" role="dialog" aria-labelledby="assignArtistModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-dark" id="assignArtistModalLabel">
                    Assign Artist
                    <span class="badge badge-primary ml-2" id="displayItemCodeBadge">---</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Form -->
            <form id="assignArtistForm" class="artist-assignment-form" data-url="{{ route('assignToArtist.save') }}">
                @csrf
                <input type="hidden" class="modal-item-code" name="item_code" required>
                <input type="hidden" name="action_type" value="assign">

                <div class="modal-body">
                    <!-- Primary Artist -->
                    <div class="form-group">
                        <label for="artistSelect" class="font-weight-bold text-dark">
                            Select GD Artist <span class="text-danger">*</span>
                        </label>
                        <select class="form-control select2-artist" id="artistSelect" name="assigned_artist" style="width: 100%;" required>
                            <option value=""></option>
                            @foreach ($artistLists as $artist)
                                <option value="{{ $artist->emp_id }}">
                                    {{ $artist->emp_id }} - {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Companion Switch -->
                    {{-- <div class="form-group mb-0">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input toggle-companion-switch" id="toggleCompanionAssign" data-target="#companionBoxAssign">
                            <label class="custom-control-label font-weight-bold text-dark" for="toggleCompanionAssign">
                                Add Companion(s)
                            </label>
                        </div>
                    </div> --}}

                    <!-- Hidden Companion Select2 -->
                    <div id="companionBoxAssign" class="form-group d-none mt-3 mb-0 pt-3 border-top">
                        <label for="companionSelect" class="font-weight-bold text-dark">
                            Select Companion(s)
                        </label>
                        <select name="companions[]" id="companionSelect" class="form-control select2-companion" style="width: 100%;" multiple="multiple">
                            @foreach($artistLists as $user)
                                <option value="{{ $user->emp_id }}">
                                    {{ $user->emp_id }} - {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-save-artist">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>


@push('js')
<script>
$(document).ready(function() {

    // 1. Initialize Select2 properly inside the modal
   var $modal = $('#assignArtistModal');
    // 1. Initialize Select2 properly inside the modal

      function initSelect2Elements() {
        $('.select2-artist').select2({
            dropdownParent: $modal,
            width: '100%',
            placeholder: "-- Select Artist --",
             allowClear: true
         });
 
         $('.select2-companion').select2({
             dropdownParent: $modal,
             width: '100%',
             placeholder: "Select companion(s)",
             allowClear: true
        });
     }
    initSelect2Elements();

    $modal.on('shown.bs.modal', function () {
         initSelect2Elements();
     });

    // 2. Show/Hide Companion Select Box when toggle switch changes
    $(document).on('change', '.toggle-companion-switch', function() {
        var targetSelector = $(this).data('target');
        var $targetBox = $(targetSelector);

        if ($(this).is(':checked')) {
            $targetBox.removeClass('d-none').hide().slideDown(180);
        } else {
            $targetBox.slideUp(180, function() {
                $(this).addClass('d-none');
                // Clear selected companions when toggled off
                $targetBox.find('select').val(null).trigger('change');
            });
        }
    });


$(document).on('click', '.open-assign-to-artist-modal', function() {
    var $btn = $(this);
    var itemCode = $btn.data('item-code');
    var rfa = $btn.data('rfa') || '';
    var currentArtist = $btn.data('current-artist') || null;
    var companions = $btn.data('companions') || [];

    // Automatically determine if already assigned based on currentArtist or explicit mode
    var isAlreadyAssigned = Boolean(currentArtist) || ($btn.data('mode') === 'reassign');
    var mode = isAlreadyAssigned ? 'reassign' : 'assign';

    var modalTitle = isAlreadyAssigned ? 'Reassign Artist?' : 'Assign to Artist?';
    var modalText = isAlreadyAssigned 
        ? 'An artist is already assigned to item ' + itemCode + '. Do you want to reassign?'
        : 'Do you want to open the artist assignment form for item ' + itemCode + (rfa ? ' (RFA: ' + rfa + ')' : '') + '?';
    var confirmText = isAlreadyAssigned ? 'Open Reassign Form' : 'Open Assign Form';

    Swal.fire({
        title: modalTitle,
        text: modalText,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // 1. Record to activity logs
            $.ajax({
                url: '/toAssignToArtist',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    item_code: itemCode,
                    rfa: rfa,
                    action: isAlreadyAssigned ? 'Opened Reassign Artist Modal' : 'Opened Assign Artist Modal',
                    mode: mode
                },
                error: function(xhr) {
                    console.error('Failed to record activity log:', xhr.responseText);
                }
            });

            // 2. Reset both forms & hide companion boxes
            $('.artist-assignment-form')[0].reset();
            // $('#reassignArtistForm')[0].reset();
            $('.select2-artist, .select2-companion').val(null).trigger('change');
            $('.toggle-companion-switch').prop('checked', false);
            $('#companionBoxAssign, #companionBoxReassign').addClass('d-none');

            // 3. Set item code & RFA
            $('#displayItemCodeBadge').text(itemCode);
            $('.modal-item-code').val(itemCode);
            $('.modal-rfa').val(rfa);

            // 4. Toggle visibility of Assign vs Re-Assign panels
            if (isAlreadyAssigned) {
                // Hide Assign Card completely, Show Re-Assign Card
                $('#assignPanelCard').addClass('d-none');
                $('#reassignPanelCard').removeClass('d-none');
                
                // Ensure Re-Assign accordion is expanded
                $('#collapseAssign').removeClass('show');
                $('#collapseReassign').addClass('show');

                // Pre-fill existing artist & companions
                if (currentArtist) {
                    $('#reassignArtistSelect').val(currentArtist).trigger('change');
                }
                if (Array.isArray(companions) && companions.length > 0) {
                    $('#toggleCompanionReassign').prop('checked', true);
                    $('#companionBoxReassign').removeClass('d-none');
                    $('#reassignCompanionsSelect').val(companions).trigger('change');
                }
            } else {
                // Show Assign Card, Hide Re-Assign Card (or remove d-none if you want both visible when unassigned)
                $('#assignPanelCard').removeClass('d-none');
                $('#reassignPanelCard').addClass('d-none');

                // Ensure Assign accordion is expanded
                $('#collapseReassign').removeClass('show');
                $('#collapseAssign').addClass('show');
            }

            // 5. Show the modal
            $('#assignArtistModal').modal('show');
        }
    });
});

    // 4. Unified AJAX Submit Handler for both Assign & Re-Assign forms
    $(document).on('submit', '.artist-assignment-form', function(e) {
        e.preventDefault();

        var $form   = $(this);
        var postUrl = $form.data('url');
        var $btn    = $form.find('.btn-save-artist');
        var origBtn = $btn.html();

        $.ajax({
            url: postUrl,
            type: "POST",
            data: $form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');
            },
            success: function(response) {
                $('#assignArtistModal').modal('hide');
                $btn.prop('disabled', false).html(origBtn);

                if ($.fn.DataTable.isDataTable('#FileSendTable')) {
                    $('#FileSendTable').DataTable().ajax.reload(null, false);
                }

                Swal.fire({
                    title: 'Success!',
                    text: response.message || 'Artist assignment saved successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(origBtn);
                var errorMsg = xhr.responseJSON?.message || 'An error occurred while saving.';

                Swal.fire({
                    title: 'Error!',
                    text: errorMsg,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    });

});
</script>
@endpush