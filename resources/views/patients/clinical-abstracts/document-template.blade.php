<div id="clinical-abstract-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: 100%;">
        <div class="letter-heading" style="padding: 15px 0; border: 1px solid black;">
            <div style="display: flex; justify-content: space-around; align-items: center;">
                <div style="text-align: center;">
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%;">
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                    <h3 style="font-weight: bold; margin: 0;">ALVIN G. PENAFIEL MD, MHA, FPCP, FPCCP</h3>
                    <p style="font-size: 1.1rem; margin: 0;">Pulmonary Medicine and Critical Care</p>
                    <div style="margin-top: 15px; font-size: 0.9rem; text-align: center;">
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
        </div>
        <div class="letter-body" style="border-left: 1px solid black; border-right: 1px solid black;">
            <div style="border-bottom: 1px solid black; padding: 5px 0; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Clinical Abstract</h3>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1.6fr; border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Name:</span>
                    <span style="margin-left: 10px;"> {{ $patient->full_name }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Abstract #:</span>
                    <span style="margin-left: 10px;"> {{ $record->abstract_number }} </span>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Gender:</span>
                    <span style="margin-left: 10px;"> {{ $patient->gender }} </span>
                </div>
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Age:</span>
                    <span style="margin-left: 10px;"> {{ $patient->age }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Birthdate:</span>
                    <span style="margin-left: 10px;"> {{ $patient->birthdate }} </span>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; height: 25px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Address:</span>
                <span style="margin-left: 10px;"> {{ $patient->address }} </span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Date Admitted:</span>
                    <span style="margin-left: 10px;"> {{ $record->date_of_admission }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Date Discharged:</span>
                    <span style="margin-left: 10px;"> {{ $record->date_of_discharge }} </span>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; height: 25px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Attending Physician:</span>
                <span style="margin-left: 10px;"> {{ $record->attending_physician }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 40px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Chief Complaint/s:</span>
                <span style="margin-left: 10px;"> {{ $record->chief_complaint }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 40px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Admitting Diagnosis/Impression:</span>
                <span style="margin-left: 10px;"> {{ $record->admitting_diagnosis }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 80px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Medical History:</span>
                <span style="margin-left: 10px;"> {{ $record->medical_history }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 90px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Physical Findings:</span>
                <span style="margin-left: 10px;"> {{ $record->physical_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 80px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Laboratory and Diagnostic Findings:</span>
                <span style="margin-left: 10px;"> {{ $record->laboratory_and_diagnostic_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 70px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Medications:</span>
                <span style="margin-left: 10px;"> {{ $record->physical_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 50px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Final Diagnosis:</span>
                <span style="margin-left: 10px;"> {{ $record->physical_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 45px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Final Disposition:</span>
                <span style="margin-left: 10px;"> {{ $record->physical_findings }} </span>
            </div>
        </div>
        <div class="letter-footer" style="margin-top: 15px;">
            <div style="display: grid; grid-template-columns: 2fr 1fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 100%; text-align: center;">{{ $record->attending_physician }}</div>
                    <div>License #: {{ $record->license_number }}</div>
                    <div style="margin: 8px 0; text-align: center"><span style="font-weight: bold; text-transform: uppercase; font-size: 0.8rem;">Attending Physician</span></div>
                </div>
            </div>
            <div style="font-size: 0.75rem; text-align: center;">
                <div>Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142</div>
                <div>St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449</div>
                <div>Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142</div>
            </div>
        </div>
    </div>
</div>