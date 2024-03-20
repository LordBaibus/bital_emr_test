<div class="modal fade" id="view-operative-technique-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">View Operative Technique</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#recordLists').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>