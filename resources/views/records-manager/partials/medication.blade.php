@if (session('status') === 'general-medications')
    <table id="records-table" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered text-nowrap">
        <thead>
            <tr>
                <th>Medication</th>
                <th>Patient Name</th>
                <th>Recorded</th>
                <th>Age</th>
                <th>Place of Clinic</th>
            </tr>
        </thead>
        <tbody>
            @foreach (session('patientRecords') as $key => $medication)
                @foreach ($medication as $item)
                    <tr>
                        <td class="align-middle">{{ $key }}</td>
                        <td class="align-middle">{{ $item->patient?->full_name }}</td>
                        <td class="align-middle">{{ $item->patient?->full_name }}</td>
                        <td class="align-middle">{{ $item->patient?->age }}</td>
                        <td class="align-middle">{{ $item->patient?->appointments()->latest()->first()?->clinic }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@elseif (session('status') === 'patient-per-medication')
    <table id="records-table" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered text-nowrap">
        <thead>
            <tr>
                <th>Medication</th>
                <th>Patient Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach (session('patientRecords') as $medication => $items)
                @foreach ($items as $prescription)
                    <tr>
                        <td class="align-middle">{{ $medication }}</td>
                        <td class="align-middle">{{ $prescription->patient?->full_name }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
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