<div id="reports-template" style="display: none;">
    @if(session('status') === 'patient-information')
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Recorded</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>Type of Transaction</th>
                    <th>Type of Assessment</th>
                    <th>Place of Clinic</th>
                </tr>
            </thead>
            <tbody>
                @forelse (session('patientRecords') as $patient)
                    <tr>
                        <td class="align-middle">{{ $patient->full_name }}</td>
                        <td class="align-middle">{{ $patient->full_name }}</td>
                        <td class="align-middle">{{ $patient->age }}</td>
                        <td class="align-middle">{{ $patient->gender }}</td>
                        <td class="align-middle">{{ $patient->address }}</td>
                        <td class="align-middle">{{ $patient->type_of_transaction }}</td>
                        <td class="align-middle">{{ $patient->visitingRecords()->latest()->first()?->assessment }}</td>
                        <td class="align-middle">{{ $patient->appointments()->latest()->first()?->clinic }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="align-middle text-center">No data available in table.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @elseif(session('status') === 'patient-per-clinic')
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>Place of Clinic</th>
                    <th>Date</th>
                    <th>Number of Patients</th>
                </tr>
            </thead>
            <tbody>
                @forelse (session('patientRecords') as $clinics => $clinic)
                    @foreach ($clinic as $dates => $date)
                        @foreach ($date as $item)
                            <tr>
                                <td class="align-middle">{{ $clinics }}</td>
                                <td class="align-middle">{{ $dates }}</td>
                                <td class="align-middle">{{ $item }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @empty
                    <tr>
                        <td colspan="3" class="align-middle text-center">No data available in table.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @elseif(session('status') === 'hmo-per-clinic')
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>Place of Clinic</th>
                    <th>Type of HMO</th>
                    <th>Date</th>
                    <th>Number of Patients</th>
                </tr>
            </thead>
            <tbody>
                @forelse (session('patientRecords') as $clinics => $clinic)
                    @foreach ($clinic as $dates => $date)
                        @foreach ($date as $item)
                            <tr>
                                <td class="align-middle">{{ $clinics }}</td>
                                <td class="align-middle">{{ $dates }}</td>
                                <td class="align-middle">{{ $item }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @empty
                    <tr>
                        <td colspan="4" class="align-middle text-center">No data available in table.</td>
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
                    <td class="align-middle text-center">No data available in table</td>
                </tr>
            </tbody>
        </table>
    @endif
</div>