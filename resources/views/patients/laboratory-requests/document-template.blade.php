<div id="laboratory-request-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
            <div style="display: flex; justify-content: space-around; align-items: center;">
                <div style="text-align: center;">
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%; padding: 10px;">
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; padding: 10px; justify-content: center;">
                    <h3 style="font-weight: bold; margin: 0;">ALVIN G. PENAFIEL MD, MHA, FPCP, FPCCP</h3>
                    <p style="font-size: 1.1rem; margin: 0;">Pulmonary Medicine and Critical Care</p>
                    <div style="margin-top: 10px; font-size: 0.9rem; text-align: center;">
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
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%; padding: 10px;">
                </div>
            </div>
        </div>
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Laboratory Request</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                @if($record->hematology)
                    <div style="font-weight: bold;">HEMATOLOGY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->hematology as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if($record->chemistry)
                    <div style="font-weight: bold;">CHEMISTRY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->chemistry as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->imaging_studies)
                    <div style="font-weight: bold;">IMAGING STUDIES</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->imaging_studies as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->renal_function_test)
                    <div style="font-weight: bold;">RENAL FUNCTION TEST</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->renal_function_test as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->urine_exam)
                    <div style="font-weight: bold;">URINE EXAM</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->urine_exam as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                <div>
                    <p style="margin: 0;">
                        Please have this test done on/or before 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->diagnostic_date->format('m/d/Y') }}</span> 
                        at 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->diagnostic_at }}</span>
                    </p>
                </div>
                <div style="font-weight: bold; margin-top: 20px;">INSTRUCTIONS</div>
                <div style="margin-left: 20px; margin-top: 5px;">{{ $record->instruction }}</div>
            </div>
        </div>
    </div>
</div>