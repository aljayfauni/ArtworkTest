<!-- Add Companion Modal -->
<div class="modal fade" id="addCompanionModal" role="dialog" aria-labelledby="addCompanionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-dark" id="addCompanionModalLabel">
                    Add Companion(s)
                    <span class="badge badge-primary ml-2" id="displayCompanionItemCodeBadge">---</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Form -->
            <form id="addCompanionForm" class="companion-assignment-form" data-url="{{ route('artwork.addCompanion') }}">
                @csrf
                <input type="hidden" class="modal-item-code" name="item_code" required>
                <input type="hidden" class="modal-rfa" name="rfa_reference">

                <div class="modal-body">
                    <!-- Companion Select2 -->
                    <div class="form-group mb-0">
                        <label for="companionOnlySelect" class="font-weight-bold text-dark">
                            Select Companion(s) <span class="text-danger">*</span>
                        </label>
                        <select name="companions[]" id="companionOnlySelect" class="form-control select2-companion-only" style="width: 100%;" multiple="multiple" required>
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
                    <button type="submit" class="btn btn-primary btn-save-companion">Save Companion(s)</button>
                </div>
            </form>

        </div>
    </div>
</div>


@push('js')
<script>
$(document).ready(function() {
    var $companionModal = $('#addCompanionModal');

    // 1. Initialize Select2 inside the Companion Modal
    function initCompanionSelect2() {
        $('.select2-companion-only').select2({
            dropdownParent: $companionModal,
            width: '100%',
            placeholder: "Select companion(s)",
            allowClear: true
        });
    }
    initCompanionSelect2();

    $companionModal.on('shown.bs.modal', function () {
        initCompanionSelect2();
    });

    // 2. Open Add Companion Modal (Trigger button should have class .open-add-companion-modal)
    $(document).on('click', '.open-add-companion-modal', function() {
        var $btn = $(this);
        var itemCode = $btn.data('item-code');
        var rfa = $btn.data('rfa') || '';

        // Reset form & Select2
        $('#addCompanionForm')[0].reset();
        $('.select2-companion-only').val(null).trigger('change');

        // Populate modal badges & hidden inputs
        $('#displayCompanionItemCodeBadge').text(itemCode);
        $companionModal.find('.modal-item-code').val(itemCode);
        $companionModal.find('.modal-rfa').val(rfa);

        $companionModal.modal('show');
    });

    // 3. Submit Form via AJAX
    $('#addCompanionForm').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var url = $form.data('url');
        var $submitBtn = $form.find('.btn-save-companion');

        $submitBtn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $form.serialize(),
            success: function(response) {
                $companionModal.modal('hide');
                Swal.fire({
                    title: 'Success!',
                    text: response.message || 'Companion(s) added successfully.',
                    icon: 'success'
                }).then(() => {
                    location.reload(); // Or refresh your DataTable
                });
            },
            error: function(xhr) {
                var errorMsg = xhr.responseJSON?.message || 'Failed to add companion(s).';
                Swal.fire('Error', errorMsg, 'error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).text('Save Companion(s)');
            }
        });
    });
});
</script>
@endpush
