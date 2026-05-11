<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Patients\AdmittingOrderController;
use App\Http\Controllers\Patients\AppointmentController;
use App\Http\Controllers\Patients\BillingController;
use App\Http\Controllers\Patients\ClinicalAbstractController;
use App\Http\Controllers\Patients\LaboratoryRecordController;
use App\Http\Controllers\Patients\LaboratoryRequestController;
use App\Http\Controllers\Patients\MedicalCertificateInPatientController;
use App\Http\Controllers\Patients\MedicalCertificateOutPatientController;
use App\Http\Controllers\Patients\MedicalClearanceController;
use App\Http\Controllers\Patients\OperativeTechniqueController;
use App\Http\Controllers\Patients\PatientController;
use App\Http\Controllers\Patients\PrescriptionController;
use App\Http\Controllers\Patients\ProcedureFormController;
use App\Http\Controllers\Patients\ReferralFormController;
use App\Http\Controllers\Patients\TabulatedRecordController;
use App\Http\Controllers\Patients\VisitingRecordController;
use App\Http\Controllers\RecordsManagerController;
use App\Http\Controllers\References\ClearanceController;
use App\Http\Controllers\References\DiagnosisController;
use App\Http\Controllers\References\GoodController;
use App\Http\Controllers\References\LaboratoryController;
use App\Http\Controllers\References\MedicationsController;
use App\Http\Controllers\References\RemarksController;
use App\Http\Controllers\References\RemarksmedicationController;
use App\Http\Controllers\References\ServiceController;
use App\Http\Controllers\References\TabulatedController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Users\OwnerProfileController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Users\RoleController;
use App\Http\Requests\Patients\TabulatedRequest;
use App\Models\Patients\AdmittingOrder;
use App\Models\Patients\Appointment;
use App\Models\Patients\Billing;
use App\Models\Patients\ClinicalAbstract;
use App\Models\Patients\LaboratoryRecord;
use App\Models\Patients\LaboratoryRequest;
use App\Models\Patients\MedicalCertificateInPatient;
use App\Models\Users\Role;
use App\Models\Users\User;
use App\Models\Patients\VisitingRecord;
use App\Models\Patients\MedicalCertificateOutPatient;
use App\Models\Patients\MedicalClearance;
use App\Models\Patients\OperativeTechnique;
use App\Models\Patients\Prescription;
use App\Models\Patients\ProcedureForm;
use App\Models\Patients\ReferralForm;
use App\Models\Patients\TabulatedRecord;
use App\Models\References\Clearance;
use App\Models\References\Diagnosis;
use App\Models\References\Good;
use App\Models\References\Laboratory;
use App\Models\References\Medications;
use App\Models\References\Remarks;
use App\Models\References\Remarksmedication;
use App\Models\References\Service;
use App\Models\References\Tabulated;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;




//Routes using auth middleware
Route::middleware('auth')->group(function(){

    //Dashboard default route
    Route::controller(DashboardController::class)->group(function() {
        Route::get('/', 'index')->name('dashboard');
        Route::get('/get-out-patient-appointments', 'getOutPatientAppointments');
        Route::get('/get-in-patient-appointments', 'getInPatientAppointments');
        Route::post('/set-session/{id}', 'setPatient');
    });

    //Patient Information routes
    Route::prefix('patients')->group(function() {
        // General information routes
        Route::controller(PatientController::class)->group(function() {
            Route::get('index', 'index')->name('patients.index');
            Route::get('create', 'create')->name('patients.create');
            Route::get('create_visiting', 'create_visiting')->name('patients.create_visiting');
            Route::post('save', 'store')->name('patients.save');
            Route::get('edit/{patient}', 'edit')->name('patients.edit');
            Route::get('view/{patient}', 'show')->name('patients.view');
            Route::put('update/{patient}', 'update')->name('patients.update');
            Route::delete('delete/{patient}', 'destroy')->name('patients.delete');
            Route::delete('delete/{visitingRecord}', 'destroy')->can('delete', 'visitingRecord')->name('visiting_records.delete');
    
            // Route to set selected and remove selected patient in session 
            Route::get('/select-patient/{patient}', 'select')->name('patients.select');
            Route::get('/remove-patient', 'remove')->name('patients.remove');
        });
    
        // Visiting record routes
        Route::controller(VisitingRecordController::class)->group(function() {
            Route::delete('delete-record/{visitingRecord}', 'destroy')->name('visiting_records.destroy');
            // Add other routes for visiting records if needed
        });

        Route::prefix('tabulated-record')->group(function() {
            Route::controller(TabulatedRecordController::class)->group(function() {
                Route::get('index', 'index')->name('tabulated_record.index');
                Route::get('view/{patient}', 'show')->name('tabulated_record.view');
                Route::post('save', 'store')->can('create', TabulatedRecord::class)->name('tabulated_record.save');
                Route::put('update/{tabulated}', 'update')->can('update', 'tabulated')->name('tabulated_record.update');
                Route::delete('delete/{tabulated}', 'destroy')->can('delete', 'tabulated')->name('tabulated_record.delete');
            });
        });


        //Visiting Records routes
        Route::prefix('visiting-records')->group(function() {
            Route::controller(VisitingRecordController::class)->group(function() {
                Route::get('index', 'index')->name('visiting_records.index');
                Route::get('view/{patient}', 'show')->name('visiting_records.view');
                Route::post('save', 'store')->can('create', VisitingRecord::class)->name('visiting_records.save');
                Route::put('update/{visitingRecord}', 'update')->can('update', 'visitingRecord')->name('visiting_records.update');
                Route::delete('delete/{visitingRecord}', 'destroy')->can('delete', 'visitingRecord')->name('visiting_records.delete');
            });
        });

        //Laboratory Records routes
        Route::prefix('laboratory-records')->group(function() {
            Route::controller(LaboratoryRecordController::class)->group(function() {
                Route::get('index', 'index')->name('laboratory_records.index');
                Route::get('view/{patient}', 'show')->name('laboratory_records.view');
                Route::post('save', 'store')->can('create', LaboratoryRecord::class)->name('laboratory_records.save');
                Route::put('update/{laboratoryRecord}', 'update')->can('update', 'laboratoryRecord')->name('laboratory_records.update');
                Route::delete('delete/{laboratoryRecord}', 'destroy')->can('delete', 'laboratoryRecord')->name('laboratory_records.delete');
            });
        });

        //Prescriptions routes
        Route::prefix('prescriptions')->group(function() {
            Route::controller(PrescriptionController::class)->group(function() {
                Route::get('index', 'index')->name('prescriptions.index');
                Route::get('view/{patient}', 'show')->name('prescriptions.view');
                Route::post('save', 'store')->can('create', Prescription::class)->name('prescriptions.save');
                Route::put('update/{prescription}', 'update')->can('update', 'prescription')->name('prescriptions.update');
                Route::delete('delete/{prescription}', 'destroy')->can('delete', 'prescription')->name('prescriptions.delete');
            });
        });

        //Laboratory requests routes
        Route::prefix('laboratory-requests')->group(function() {
            Route::controller(LaboratoryRequestController::class)->group(function() {
                Route::get('index', 'index')->name('laboratory_requests.index');
                Route::get('view/{patient}', 'show')->name('laboratory_requests.view');
                Route::post('save', 'store')->can('create', LaboratoryRequest::class)->name('laboratory_requests.save');
                Route::put('update/{laboratoryRequest}', 'update')->can('update', 'laboratoryRequest')->name('laboratory_requests.update');
                Route::delete('delete/{laboratoryRequest}', 'destroy')->can('delete', 'laboratoryRequest')->name('laboratory_requests.delete');
            });
        });

        //Medical Certificate routes
        Route::prefix('medical-certificates')->group(function() {
            //out-patient routes
            Route::prefix('out-patients')->group(function() {
                Route::controller(MedicalCertificateOutPatientController::class)->group(function() {
                    Route::get('index', 'index')->name('out_patients.index');
                    Route::get('view/{patient}', 'show')->name('out_patients.view');
                    Route::post('save', 'store')->can('create', MedicalCertificateOutPatient::class)->name('out_patients.save');
                    Route::put('update/{medicalCertificateOutPatient}', 'update')->can('update', 'medicalCertificateOutPatient')->name('out_patients.update');
                    Route::delete('delete/{medicalCertificateOutPatient}', 'destroy')->can('delete', 'medicalCertificateOutPatient')->name('out_patients.delete');
                });
            });

            //in-patient routes
            Route::prefix('in-patients')->group(function() {
                Route::controller(MedicalCertificateInPatientController::class)->group(function() {
                    Route::get('index', 'index')->name('in_patients.index');
                    Route::get('view/{patient}', 'show')->name('in_patients.view');
                    Route::post('save', 'store')->can('create', MedicalCertificateInPatient::class)->name('in_patients.save');
                    Route::put('update/{medicalCertificateInPatient}', 'update')->can('update', 'medicalCertificateInPatient')->name('in_patients.update');
                    Route::delete('delete/{medicalCertificateInPatient}', 'destroy')->can('delete', 'medicalCertificateInPatient')->name('in_patients.delete');
                });
            });
        });

        //Referral forms routes
        Route::prefix('referral-forms')->group(function() {
            Route::controller(ReferralFormController::class)->group(function() {
                Route::get('index', 'index')->name('referral_forms.index');
                Route::get('view/{patient}', 'show')->name('referral_forms.view');
                Route::post('save', 'store')->can('create', ReferralForm::class)->name('referral_forms.save');
                Route::put('update/{referralForm}', 'update')->can('update', 'referralForm')->name('referral_forms.update');
                Route::delete('delete/{referralForm}', 'destroy')->can('delete', 'referralForm')->name('referral_forms.delete');
            });
        });

        //Admitting orders routes
        Route::prefix('admitting-orders')->group(function() {
            Route::controller(AdmittingOrderController::class)->group(function() {
                Route::get('index', 'index')->name('admitting_orders.index');
                Route::get('view/{patient}', 'show')->name('admitting_orders.view');
                Route::post('save', 'store')->can('create', AdmittingOrder::class)->name('admitting_orders.save');
                Route::put('update/{admittingOrder}', 'update')->can('update', 'admittingOrder')->name('admitting_orders.update');
                Route::delete('delete/{admittingOrder}', 'destroy')->can('delete', 'admittingOrder')->name('admitting_orders.delete');
            });
        });

        //Procedure forms routes
        Route::prefix('procedure-forms')->group(function() {
            Route::controller(ProcedureFormController::class)->group(function() {
                Route::get('index', 'index')->name('procedure_forms.index');
                Route::get('view/{patient}', 'show')->name('procedure_forms.view');
                Route::post('save', 'store')->can('create', ProcedureForm::class)->name('procedure_forms.save');
                Route::put('update/{procedureForm}', 'update')->can('update', 'procedureForm')->name('procedure_forms.update');
                Route::delete('delete/{procedureForm}', 'destroy')->can('delete', 'procedureForm')->name('procedure_forms.delete');
            });
        });

        //Operative technique routes
        Route::prefix('operative-techniques')->group(function() {
            Route::controller(OperativeTechniqueController::class)->group(function() {
                Route::get('index', 'index')->name('operative_techniques.index');
                Route::get('view/{patient}', 'show')->name('operative_techniques.view');
                Route::post('save', 'store')->can('create', OperativeTechnique::class)->name('operative_techniques.save');
                Route::put('edit/{operativeTechnique}', 'update')->can('update', 'operativeTechnique')->name('operative_techniques.update');
                Route::delete('delete/{operativeTechnique}', 'destroy')->can('delete', 'operativeTechnique')->name('operative_techniques.delete');
            });
        });

        //Medical clearance routes
        Route::prefix('medical-clearances')->group(function() {
            Route::controller(MedicalClearanceController::class)->group(function() {
                Route::get('index', 'index')->name('medical_clearances.index');
                Route::get('view/{patient}', 'show')->name('medical_clearances.view');
                Route::post('save', 'store')->can('create', MedicalClearance::class)->name('medical_clearances.save');
                Route::put('update/{medicalClearance}', 'update')->can('update', 'medicalClearance')->name('medical_clearances.update');
                Route::delete('delete/{medicalClearance}', 'destroy')->can('delete', 'medicalClearance')->name('medical_clearances.delete');
            });
        });

        //Clinical abstract routes
        Route::prefix('clinical-abstracts')->group(function() {
            Route::controller(ClinicalAbstractController::class)->group(function() {
                Route::get('index', 'index')->name('clinical_abstracts.index');
                Route::get('view/{patient}', 'show')->name('clinical_abstracts.view');
                Route::post('save', 'store')->can('create', ClinicalAbstract::class)->name('clinical_abstracts.save');
                Route::put('update/{clinicalAbstract}', 'update')->can('update', 'clinicalAbstract')->name('clinical_abstracts.update');
                Route::delete('delete/{clinicalAbstract}', 'destroy')->can('delete', 'clinicalAbstract')->name('clinical_abstracts.delete');
            });
        });

        //Billing routes
        Route::prefix('billings')->group(function() {
            Route::controller(BillingController::class)->group(function() {
                Route::get('index', 'index')->name('billings.index');
                Route::get('view/{patient}', 'show')->name('billings.view');
                Route::post('save', 'store')->can('create', Billing::class)->name('billings.save');
                Route::put('update/{billing}', 'update')->can('update', 'billing')->name('billings.update');
                Route::delete('delete/{billing}', 'destroy')->can('delete', 'billing')->name('billings.delete');
            });
        });

        //Appointments routes
        Route::prefix('appointments')->group(function() {
            Route::controller(AppointmentController::class)->group(function() {
                Route::get('index', 'index')->name('appointments.index');
                Route::get('out-patients', 'index')->name('appointments.out_patients');
                Route::get('in-patients', 'index')->name('appointments.in_patients');
                Route::get('view/{patient}', 'show')->name('appointments.view');
                Route::post('save', 'store')->can('create', Appointment::class)->name('appointments.save');
                Route::put('update/{appointment}', 'update')->can('update', 'appointment')->name('appointments.update');
                Route::delete('delete/{appointment}', 'destroy')->can('delete', 'appointment')->name('appointments.delete');
                Route::post('/save-from-dashboard', 'saveFromDashboard')->name('appointments.dashboard_save');
            });
        });

    });

    //References routes
    Route::prefix('references')->group(function() {
        //services routes
        Route::prefix('services')->group(function() {
            Route::controller(ServiceController::class)->group(function() {
                Route::get('index', 'index')->name('services.index');
                Route::get('view/{patient}', 'show')->name('services.view');
                Route::post('save', 'store')->can('create', Service::class)->name('services.save');
                Route::put('update/{service}', 'update')->can('update', 'service')->name('services.update');
                Route::delete('delete/{service}', 'destroy')->can('delete', 'service')->name('services.delete');
            });
        });

        //goods routes
        Route::prefix('goods')->group(function() {
            Route::controller(GoodController::class)->group(function() {
                Route::get('index', 'index')->name('goods.index');
                Route::get('view/{patient}', 'show')->name('goods.view');
                Route::post('save', 'store')->can('create', Good::class)->name('goods.save');
                Route::put('update/{good}', 'update')->can('update', 'good')->name('goods.update');
                Route::delete('delete/{good}', 'destroy')->can('delete', 'good')->name('goods.delete');
            });
        });

        Route::prefix('medications')->group(function() {
            Route::controller(MedicationsController::class)->group(function() {
                Route::get('index', 'index')->name('medications.index');
                Route::get('view/{patient}', 'show')->name('medications.view');
                Route::post('save', 'store')->can('create', Medications::class)->name('medications.save');
                Route::put('update/{medications}', 'update')->can('update', 'medications')->name('medications.update');
                Route::delete('delete/{medications}', 'destroy')->can('delete', 'medications')->name('medications.delete');
            });
        });
        
        Route::prefix('remarks')->group(function() {
            Route::controller(RemarksController::class)->group(function() {
                Route::get('index', 'index')->name('remarks.index');
                Route::get('view/{patient}', 'show')->name('remarks.view');
                Route::post('save', 'store')->can('create', Remarks::class)->name('remarks.save');
                Route::put('update/{remarks}', 'update')->can('update', 'remarks')->name('remarks.update');
                Route::delete('delete/{remarks}', 'destroy')->can('delete', 'remarks')->name('remarks.delete');
            });
        });

        Route::prefix('remarkmedication')->group(function() {
            Route::controller(RemarksmedicationController::class)->group(function() {
                Route::get('index', 'index')->name('remarkmedication.index');
                Route::get('view/{patient}', 'show')->name('remarksmedication.view');
                Route::post('save', 'store')->can('create', Remarksmedication::class)->name('remarksmedication.save');
                Route::put('update/{remarksmedication}', 'update')->can('update', 'remarksmedication')->name('remarksmedication.update');
                Route::delete('delete/{remarksmedication}', 'destroy')->can('delete', 'remarksmedication')->name('remarksmedication.delete');
            });
        });
        Route::prefix('diagnosis')->group(function() {
            Route::controller(DiagnosisController::class)->group(function() {
                Route::get('index', 'index')->name('diagnosis.index');
                Route::get('view/{patient}', 'show')->name('diagnosis.view');
                Route::post('save', 'store')->can('create', Diagnosis::class)->name('diagnosis.save');
                Route::put('update/{diagnosis}', 'update')->can('update', 'diagnosis')->name('diagnosis.update');
                Route::delete('delete/{diagnosis}', 'destroy')->can('delete', 'diagnosis')->name('diagnosis.delete');
            });
        });
        Route::prefix('clearance')->group(function() {
            Route::controller(ClearanceController::class)->group(function() {
                Route::get('index', 'index')->name('clearance.index');
                Route::get('view/{patient}', 'show')->name('clearance.view');
                Route::post('save', 'store')->can('create', Clearance::class)->name('clearance.save');
                Route::put('update/{clearance}', 'update')->can('update', 'clearance')->name('clearance.update');
                Route::delete('delete/{clearance}', 'destroy')->can('delete', 'clearance')->name('clearance.delete');
            });
        });

 
        Route::prefix('laboratory-packages')->group(function() {
            Route::controller(LaboratoryController::class)->group(function() {
                Route::get('index', 'index')->name('laboratory-packages.index');
                Route::get('view/{patient}', 'show')->name('laboratory-packages.view');
                Route::post('save', 'store')->can('create', Laboratory::class)->name('laboratory-packages.save');
                Route::put('update/{laboratory}', 'update')->can('update', 'laboratory-packages')->name('laboratory-packages.update');
                Route::delete('delete/{laboratory}', 'destroy')->can('delete', 'laboratory-packages')->name('laboratory-packages.delete');
            });
        });
        Route::prefix('tabulated-list')->group(function() {
            Route::controller(TabulatedController::class)->group(function() {
                Route::get('index', 'index')->name('tabulated-list.index');
                Route::get('view/{patient}', 'show')->name('tabulated-list.view');
                Route::post('save', 'store')->can('create', Tabulated::class)->name('tabulated-list.save');
                Route::put('update/{tabulated}', 'update')->can('update', 'tabulated-list')->name('tabulated-list.update');
                Route::delete('delete/{tabulated}', 'destroy')->can('delete', 'tabulated-list')->name('tabulated-list.delete');
            });
        });
    });

    //Users routes
    Route::prefix('users')->group(function(){

        //Grouped routes using RoleController || User Groups routes
        Route::controller(RoleController::class)->group(function(){
            Route::prefix('credentials')->group(function() {
                Route::get('index', 'index')->name('user_credentials.index');
                Route::post('save', 'store')->can('create', Role::class)->name('user_credentials.save');
                Route::put('update/{role}', 'update')->can('update', 'role')->name('user_credentials.update');
                Route::delete('delete/{role}', 'destroy')->can('delete', 'role')->name('user_credentials.delete');
            });
        });

        //Grouped routes using UserController || User Accounts routes
        Route::controller(UserController::class)->group(function() {
            Route::prefix('accounts')->group(function() {
                Route::get('index', 'index')->name('user_accounts.index');
                Route::post('save', 'store')->can('create', User::class)->name('user_accounts.save');
                Route::put('update/{user}', 'update')->can('update', 'user')->name('user_accounts.update');
                Route::delete('delete/{user}', 'destroy')->can('delete', 'user')->name('user_accounts.delete');
            });
        });

        //Routes for owner profile
        Route::controller(OwnerProfileController::class)->group(function() {
            Route::prefix('profile')->group(function() {
                Route::get('/', 'index')->name('owner_profile.index');
                Route::post('/edit-details', 'updateDetails')->name('owner_profile.edit_details');
                Route::post('/bir-form', 'updateDetails')->name('owner_profile.bir_form');
            });
        });
    });

    //retrieving data from controllers
    Route::controller(VisitingRecordController::class)->group(function() {
        Route::get('get-icd-10-codes', 'getIcd10Codes');
        Route::get('get-icd-10-descriptions', 'getIcd10Descriptions');
        Route::get('new-billing/{data}', 'newBilling');
    });

    //additional billing routes for goods and services
    Route::controller(BillingController::class)->group(function() {
        Route::get('get-services', 'getServices');
        Route::get('get-goods', 'getGoods');
        Route::get('get-particulars', 'getParticulars');
        Route::get('get-particulars-of-billing-record/{id}', 'getBillingRecordParticulars');
    });

    //records manager route
    Route::controller(RecordsManagerController::class)->group(function() {
        Route::prefix('records-manager')->group(function() {
            Route::get('patients-report', 'index')->name('records_manager.patients');
            Route::get('filter-patients', 'filterPatients')->name('records_manager.patient_filter');

            Route::get('medications-report', 'index')->name('records_manager.medications');
            Route::get('filter-medications', 'filterMedications')->name('records_manager.medication_filter');

            Route::get('/', 'index')->name('records_manager.billings');
            Route::get('filter-billings', 'filterBillings')->name('records_manager.billing_filter');
        });
    });

    //settings route
    Route::controller(SettingController::class)->group(function() {
        Route::get('settings', 'index')->name('settings');
        Route::post('settings/save/{settings}', 'saveSettings')->name('settings.save');
    });
});

//route to migrate database for new use
Route::get('/seed-fresh', function() {
    Artisan::call('migrate:fresh --seed --seeder=DatabaseSeeder');
});