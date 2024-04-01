<div id="procedure-form-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; border: 1px solid black; height: auto;">
        <div class="letter-heading" style="border-bottom: 1px solid black;">
            <div style="display: flex; justify-content: space-around; align-items: center;">
                <div style="text-align: center;">
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%; padding: 10px;">
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; padding: 10px; justify-content: center; border-right: 1px solid black;">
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
                <div style="text-align: center; padding: 10px;">
                    <span>Procedure #:</span><br>
                    <span>{{ $record->procedure_number }}</span>
                </div>
            </div>
        </div>
        <div class="letter-body">
            <div style="border-bottom: 1px solid black; padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Procedure Report</h3>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Type of Procedure:</span>
                <p style="margin: 5px; text-wrap: wrap;">{{ $record->type_of_procedure }}</p>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1fr; border-bottom: 1px solid black;">
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Name:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->full_name }}</p>
                </div>
                <div style="padding: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold;">Date:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $record->date->format('m/d/Y') }}</p>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black;">
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Gender:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->gender }}</p>
                </div>
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Age:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->age }}</p>
                </div>
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Birthdate:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->birthdate }}</p>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Address:</span>
                <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->address }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Attending Physician:</span>
                <p style="margin: 5px; text-wrap: wrap;">{{ $record->attending_physician }}</p>
            </div>
        </div>
        <div class="letter-footer" style="position: relative; bottom: 0;">
            
        </div>
    </div>
</div>