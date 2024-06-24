<div id="appointment-document-{{$record->id}}" style="display: none;">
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
                <h3 style="margin: 0; text-transform: uppercase;">Appointment</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Clinic:</div>
                    <div style="margin-top: 10px;">{{ $record->clinic }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment For:</div>
                    <div style="margin-top: 10px;">{{ $record->appointment_for }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment Date:</div>
                    <div style="margin-top: 10px;">{{ $record->appointment_date }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment Time:</div>
                    <div style="margin-top: 10px;">{{ $record->appointment_time }}</div>
                </div>
            </div>
        </div>
    </div>
</div>