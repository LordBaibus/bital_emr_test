<div class="modal fade" id="new-visiting-record-modal" tabindex="-1" role="dialog" aria-labelledby="newVisitingRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="newVisitingRecordModalLabel">Add New Visiting Record</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="create-visiting-record-form" method="POST" action="{{ route('patients.save') }}">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label for="diagnosis-select">Diagnosis</label>
              <select id="diagnosis-select" name="diagnosis" class="form-control form-control-sm col-12">
                <!-- Options will be loaded dynamically -->
              </select>
            </div>
            <div class="form-group">
              <label for="icd-10-select">ICD-10 Code</label>
              <select id="icd-10-select" name="icd_10_code" class="form-control form-control-sm col-12">
                <!-- Options will be loaded dynamically -->
              </select>
            </div>
            <div class="form-group">
              <label for="visit-date">Visit Date</label>
              <input type="date" id="visit-date" name="visit_date" class="form-control">
            </div>
            <!-- Add any other fields you need here -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save Record</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
$(document).ready(function() {
    // Initialize select2 for diagnosis
    $('#diagnosis-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 'resolve',
        placeholder: 'Select diagnosis',
        ajax: {
            url: "/get-icd-10-descriptions", // Your endpoint to fetch diagnosis data
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.description,
                            id: item.description // Use a unique ID if available
                        };
                    })
                };
            },
            cache: true
        }
    });

    // Initialize select2 for ICD-10 codes
    $('#icd-10-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 'resolve',
        placeholder: 'Select ICD-10 Code',
        ajax: {
            url: "/get-icd-10-codes", // Your endpoint to fetch ICD-10 codes data
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.code,
                            id: item.code // Use a unique ID if available
                        };
                    })
                };
            },
            cache: true
        }
    });
});
</script>


