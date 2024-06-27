<div id="prescription-document-{{$record->id}}" style="display: none; margin: 0;">
    <div class="container" style="font-family: sans-serif; width: 100%;">
        <div style="display: flex; justify-content: space-around;">
            <div style="text-align: center;">
                <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%;">
            </div>
            <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                <h2 style="font-weight: bold; margin: 0;">{{ $settings->header_report['header_title'] }}</h2>
                <p style="font-size: 1.3rem; margin: 0;">{{ $settings->header_report['header_sub'] }}</p>
                <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                    <div>
                        <span>Greencity Medical Center (room 29) Mon-Wed-Fri 2-5pm</span>
                    </div>
                    <div>
                        <span>St. John Paul II Medical Center (OPD) every Tues 3-5pm</span>
                    </div>
                    <div>
                        <span>Alphamed Building - every Thurs 3-5pm</span>
                    </div>
                </div>
            </div>
            <div style="text-align: center;">
                <img src="{{ $settings->logo2_image }}" width="100" height="100" style="border-radius: 50%;">
            </div>
        </div>

        <div style="text-align: center;">
            <h3>Prescriptions</h3>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <div style="margin: 0;">
                <p style="margin: 0;">Patient name: <span style="font-weight: bold">{{ strtoupper($patient->full_name) }}</span></p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Age: {{ $patient->age }}</p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Sex: {{ $patient->gender }}</p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Date: {{ $record->date_prescribed->format('m/d/Y') }}</p>
            </div>
        </div>

        <table style="width: 100%; font-size: 1rem; margin: 10px 0; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; font-size: 1.2rem;">
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">MEDICATION</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">QTY</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">AM</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">NN</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">PM</th>
                    <th style="width: 10%; padding: 5px; border: 1px solid lightgray">BEDTIME</th>
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">REMARKS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($record->medication as $index => $data)
                    <tr>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $data ? $data : '' }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->quantity ? $record->quantity[$index] : 0 }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->am ? $record->am[$index] : 0 }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->nn ? $record->nn[$index] : 0 }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->pm ? $record->pm[$index] : 0 }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->bedtime ? $record->bedtime[$index] : 0 }}</td>
                        <td style="padding: 5px; border: 1px solid lightgray">{{ $record->remarks ? $record->remarks[$index] : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; justify-content: end;">
            <div style="border: 1px solid lightgray; border-radius: 10px; padding: 15px 30px; position: absolute; bottom: 10; text-align: center;">
                <h3 style=" margin: 0;">{{$settings->stamp_information['stamp_title'] }}</h3>
                <p style="margin: 0;">{{$settings->stamp_information['stamp_info'] }}</p>
                <p style="margin: 0;">PRC License # {{$settings->stamp_information['prc_license'] }}</p>
                <p style="margin: 0;">PHIC Acrreditation # {{$settings->stamp_information['phic_accreditation'] }}</p>
                <p style="margin: 0;">PTR # {{$settings->stamp_information['ptr'] }}</p>
                <p style="margin: 0;">S2 # {{$settings->stamp_information['s2'] }}</p>
            </div>
        </div>
    </div>
</div>