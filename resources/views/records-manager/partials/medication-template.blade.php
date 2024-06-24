<div id="medication-template" style="display: none; width: 100%;">
    @if (session('status') === 'general-medications')
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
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
                @forelse (session('patientRecords') as $key => $medication)
                    @foreach ($medication as $item)
                        <tr>
                            <td class="align-middle">{{ $key }}</td>
                            <td class="align-middle">{{ $item->patient?->full_name }}</td>
                            <td class="align-middle">{{ $item->patient?->full_name }}</td>
                            <td class="align-middle">{{ $item->patient?->age }}</td>
                            <td class="align-middle">{{ $item->patient?->appointments()->latest()->first()?->clinic }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" class="align-middle text-center">No data available in table.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @elseif (session('status') === 'patient-per-medication')
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>Medication</th>
                    <th>Patient Name</th>
                </tr>
            </thead>
            <tbody>
                @forelse (session('patientRecords') as $medication => $items)
                    @foreach ($items as $prescription)
                        <tr>
                            <td class="align-middle">{{ $medication }}</td>
                            <td class="align-middle">{{ $prescription->patient?->full_name }}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="2" class="align-middle text-center">No data available in table.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>Patient Information</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th class="text-center">No data available in table.</th>
                </tr>
            </tbody>
        </table>
    @endif
</div>