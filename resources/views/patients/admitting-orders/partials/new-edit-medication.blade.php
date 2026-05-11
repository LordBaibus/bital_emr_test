<div class="container-fluid">
    <div class="row">
        <div class="col">
            <div class="d-flex">
                <span class="font-weight-bold text-uppercase">MEDICATIONS</span>
                <div style="margin-left: auto; margin-right: auto;" class="btn-sm">
                    <span class="font-weight-bold text-uppercase">MEDICATION REMARKS</span>
                  </div>
            </div>
        </div>
        <div class="w-100"></div>
        <fieldset id="medications-fieldset-{{$record->id}}" class="mb-2 container-fluid">
            <div class="row mt-2" style="max-height: 290px; overflow-y: auto;">
                <table class="table table-sm table-bordered table-striped text-start" id="admitting-table-{{$record->id}}" style="font-size: 0.9rem;">
                    <thead class="table-dark" style="position: sticky; top: 0; left: 0; right: 0; margin: 0;">
                        <tr>
                    
                        </tr>
                    </thead>
                    <tbody>
                        @php
                              $data = range(1, 25); // Creates an array [1, 2, 3]
                            $itemCount = count($data);
                        @endphp
                        @foreach (range(0, $itemCount - 1) as $index)
                            <tr id="edited_row{{$index + 1}}">
                                <td>
                                    <input class="form-control form-control-sm" type="text" name="medinput" id="medications{{$index + 1}}" 
                                    value="{{ isset($record->medications[$index]) ? $record->medications[$index] : '' }}"  autocomplete="off"
                                  >
                                  <div class="suggestions"    name="suggestinput"  id="suggestions{{$index + 1}}" ></div>
                                </td>
                            
                     
                                <td>
                                    <input class="form-control form-control-sm remarks-input" type="text" name="remarksinput" id="medicationremark{{$index + 1}}"  value="{{ isset($record->medicationremark[$index]) ? $record->medicationremark[$index] : '' }}" autocomplete="off">
                                    <div class="suggestion" id="suggestion{{$index + 1}}"></div>
                                </td>
                             
                               
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </fieldset>
    </div>
</div>

<hr>
<script>
    document.addEventListener('DOMContentLoaded', () => {
    // Convert the entire collection of medication and remarks to JavaScript variables
    const previousMedications = @json($medications->pluck('name'));
    const previousRemarks = @json($items->pluck('name'));

    // Helper function to parse JSON safely
    function safeJsonParse(jsonString) {
        try {
            return JSON.parse(jsonString);
        } catch (e) {
            console.error('Error parsing JSON:', e);
            return [];
        }
    }

    // Function to get unique inputs for autocomplete suggestions
    function getUniqueInputs(inputArray) {
        return [...new Set(inputArray.flatMap(item => safeJsonParse(item)))];
    }

    const uniqueMedications = getUniqueInputs(previousMedications);
    const uniqueRemarks = getUniqueInputs(previousRemarks);

    // Generic function to show suggestions based on input
    function showSuggestions(inputElement, suggestionsDiv, uniqueInputs) {
    // Clear previous suggestions
    suggestionsDiv.innerHTML = '';
    
    const value = inputElement.value.trim();
    if (!value) return;

    // Filter unique inputs to include any item containing the current input
    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered results, display them
        filteredInputs.forEach(input => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'suggestion-item';
            suggestionItem.textContent = input;
            
            // Add click event to suggestion item
            suggestionItem.addEventListener('click', () => {
                inputElement.value = input;
                suggestionsDiv.innerHTML = ''; // Clear suggestions
            });
            
            suggestionsDiv.appendChild(suggestionItem);
        });
    } else {
        // If no results found, show the "No results" message
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = 'No results found. Could you please input in the references?';
        suggestionsDiv.appendChild(noResultsMessage);
    }
}


    // Event handler for input fields
    function handleInput(event) {
        const inputField = event.target;
        const suggestionsDiv = inputField.nextElementSibling;

        if (inputField.id.startsWith('medicationremark')) {
            showSuggestions(inputField, suggestionsDiv, uniqueRemarks);
        } else if (inputField.id.startsWith('medications')) {
            showSuggestions(inputField, suggestionsDiv, uniqueMedications);
        }
    }

    // Add event listeners to all remarks and medication inputs
    document.querySelectorAll('input[id^="medicationremark"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });

    document.querySelectorAll('input[id^="medications"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });
});
</script>