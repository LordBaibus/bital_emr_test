@if(session('status') === 'billing-information')

@else
    <table id="records-table" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered text-nowrap">
        <thead>
            <tr>
                <th>Patient Information</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
@endif