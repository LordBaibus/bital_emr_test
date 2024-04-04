<div id="in-patient-document-{{$record->id}}" style="display: none;">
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
        <div class="letter-body" style="margin-top: 30px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Medical Certificate</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="text-align: right;">
                    <span>Certificate No. : <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->certificate_number }}</span></span>
                </div>
                <div>
                    <span>To Whom It May Concern,</span>
                </div>
                <div style="margin-top: 50px;">
                    <p style="text-wrap: wrap; line-height: 1.5;">
                        This is to certify that, <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->full_name }}</span>,
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->age }}</span>, a resident of 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->address }}</span>,
                        was confined in this institution from 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->date_of_admission->format('m/d/Y') }}</span>
                        to
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->date_of_discharge->format('m/d/Y') }}</span>
                        because of:
                    </p>
                </div>
                <div style="margin-top: 10px;">
                    <div style="display: grid; grid-template-columns: 1fr 4fr; margin-top: 20px;">
                        <div style="font-weight: bold;">
                            Diagnosis:
                        </div>
                        <div style="border-bottom: 1px solid black;">
                            <div style="text-wrap: wrap; padding: 0 5px;">{{ $record->diagnosis }}</div>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 4fr; margin-top: 20px;">
                        <div style="font-weight: bold;">
                            Operation:
                        </div>
                        <div style="border-bottom: 1px solid black;">
                            <div style="text-wrap: wrap; padding: 0 5px;">{{ $record->operation }}</div>
                        </div>
                    </div>
                    <div style="margin-top: 20px;">
                        <div style="margin-bottom: 10px; font-weight: bold;">Remarks:</div>
                        <div style="border-bottom: 1px solid black; padding: 0 5px; text-wrap: wrap;">{{ $record->remarks }}</div>
                    </div>
                </div>
                <div style="margin-top: 30px;">
                    <p>
                        This certification is issued upon the request of the patient for whatever purpose/s it may serve
                        <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->disclaimer }}</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin: 50px auto 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1.5fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 80%; text-align: center;">{{ $record->attending_physician }} , MD</div>
                    <div style="margin-left: 15px; margin-top: 10px;">License #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->license }}</span></div>
                    <div style="margin-left: 15px; margin-top: 10px;">PTR #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->ptr }}</span></div>
                </div>
            </div>
            <div style="position: absolute; bottom: 0; left: 0; right: 0; margin-left: auto; margin-right: auto; width: 80%; text-align: center;">
                <div style="font-size: 0.8rem;">
                    Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142
                </div>
                <div style="font-size: 0.8rem;">
                    St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449
                </div>
                <div style="font-size: 0.8rem;">
                    Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142
                </div>
            </div>
        </div>
    </div>
</div>