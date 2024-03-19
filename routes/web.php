<?php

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
use App\Http\Controllers\Patients\VisitingRecordController;
use App\Http\Controllers\References\ServiceController;
use App\Http\Controllers\References\ServiceDescriptionController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Users\RoleController;
use App\Models\Patients\ClinicalAbstract;
use App\Models\Users\Role;
use App\Models\Users\User;
use App\Models\Patients\VisitingRecord;
use App\Models\Patients\MedicalCertificateOutPatient;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;




//Routes using auth middleware
Route::middleware('auth')->group(function(){

    //Dashboard default route
    Route::get('/', function(){
        return view('dashboard');
    })->name('dashboard');

    //Patient Information routes
    Route::prefix('patients')->group(function() {
        //general information routes
        Route::controller(PatientController::class)->group(function() {
            Route::get('index', 'index')->name('patients.index');
            Route::get('create', 'create')->name('patients.create');
            Route::post('save', 'store')->name('patients.save');
            Route::get('edit/{patient}', 'edit')->name('patients.edit');
            Route::put('update/{patient}', 'update')->name('patients.update');
            Route::delete('delete/{patient}', 'destroy')->name('patients.delete');
            
            //route to set selected and remove selected patient in session 
            Route::get('/select-patient/{patient}', 'select')->name('patients.select');
            Route::get('/remove-patient', 'remove')->name('patients.remove');
        });

        //Visiting Records routes
        Route::prefix('visiting-records')->group(function() {
            Route::controller(VisitingRecordController::class)->group(function() {
                Route::get('index', 'index')->name('visiting_records.index');
                Route::get('view/{patient}', 'show')->name('visiting_records.view');
                Route::post('save', 'store')->can('create', VisitingRecord::class)->name('visiting_records.save');
                Route::put('update/{visitinrecord}', 'update')->can('update', 'visitingrecord')->name('visiting_records.update');
                Route::delete('delete/{visitingrecord}', 'destroy')->can('delete', 'visitingrecord')->name('visiting_records.delete');
            });
        });

        //Laboratory Records routes
        Route::prefix('laboratory-records')->group(function() {
            Route::controller(LaboratoryRecordController::class)->group(function() {
                Route::get('index', 'index')->name('laboratory_records.index');
            });
        });

        //Prescriptions routes
        Route::prefix('prescriptions')->group(function() {
            Route::controller(PrescriptionController::class)->group(function() {
                Route::get('index', 'index')->name('prescriptions.index');
            });
        });

        //Laboratory requests routes
        Route::prefix('laboratory-requests')->group(function() {
            Route::controller(LaboratoryRequestController::class)->group(function() {
                Route::get('index', 'index')->name('laboratory_requests.index');
            });
        });

        //Medical Certificate routes
        Route::prefix('medical-certificate')->group(function() {
            //out-patient routes
            Route::prefix('out-patient')->group(function() {
                Route::controller(MedicalCertificateOutPatientController::class)->group(function() {
                    Route::get('index', 'index')->name('out_patient.index');
                    Route::get('view/{patient}', 'show')->name('out_patient.view');
                    Route::post('save', 'store')->can('create', MedicalCertificateOutPatient::class)->name('out_patient.save');
                    Route::put('update/{medicalCertificateOutPatient}', 'update')->can('update', 'medicalCertificateOutPatient')->name('out_patient.update');
                    Route::delete('delete/{medicalCertificateOutPatient}', 'destroy')->can('delete', 'medicalCertificateOutPatient')->name('out_patient.delete');
                });
            });

            //in-patient routes
            Route::prefix('in-patient')->group(function() {
                Route::controller(MedicalCertificateInPatientController::class)->group(function() {
                    Route::get('index', 'index')->name('in_patient.index');
                });
            });
        });

        //Referral forms routes
        Route::prefix('referral-forms')->group(function() {
            Route::controller(ReferralFormController::class)->group(function() {
                Route::get('index', 'index')->name('referral_forms.index');
            });
        });

        //Admitting orders routes
        Route::prefix('admitting-orders')->group(function() {
            Route::controller(AdmittingOrderController::class)->group(function() {
                Route::get('index', 'index')->name('admitting_orders.index');
            });
        });

        //Procedure forms routes
        Route::prefix('procedure-forms')->group(function() {
            Route::controller(ProcedureFormController::class)->group(function() {
                Route::get('index', 'index')->name('procedure_forms.index');
            });
        });

        //Operative technique routes
        Route::prefix('operative-techniques')->group(function() {
            Route::controller(OperativeTechniqueController::class)->group(function() {
                Route::get('index', 'index')->name('operative_techniques.index');
            });
        });

        //Medical clearance routes
        Route::prefix('medical-clearance')->group(function() {
            Route::controller(MedicalClearanceController::class)->group(function() {
                Route::get('index', 'index')->name('medical_clearance.index');
            });
        });

        //Clinical abstract routes
        Route::prefix('clinical-abstract')->group(function() {
            Route::controller(ClinicalAbstractController::class)->group(function() {
                Route::get('index', 'index')->name('clinical_abstract.index');
                Route::get('view/{patient}', 'show')->name('clinical_abstract.view');
                Route::post('save', 'store')->can('create', ClinicalAbstract::class)->name('clinical_abstract.save');
                Route::put('update/{clinicalAbstract}', 'update')->can('update', 'clinicalAbstract')->name('clinical_abstract.edit');
                Route::delete('delete/{clinicalAbstract}', 'destroy')->can('delete', 'clinicalAbstract')->name('clinical_abstract.delete');
            });
        });

        //Billing routes
        Route::prefix('billing')->group(function() {
            Route::controller(BillingController::class)->group(function() {
                Route::get('index', 'index')->name('billing.index');
            });
        });

        //Appointments routes
        Route::prefix('appointments')->group(function() {
            Route::controller(AppointmentController::class)->group(function() {
                Route::get('index', 'index')->name('appointments.index');
            });
        });

    });

    //References routes
    Route::prefix('references')->group(function() {
        //services description routes
        Route::prefix('service-description')->group(function() {
            Route::controller(ServiceDescriptionController::class)->group(function() {
                Route::get('index', 'index')->name('service_description.index');
            });
        });

        //services routes
        Route::prefix('services')->group(function() {
            Route::controller(ServiceController::class)->group(function() {
                Route::get('index', 'index')->name('services.index');
            });
        });
    });

    //Users routes
    Route::prefix('users')->group(function(){

        //Grouped routes using RoleController || User Groups routes
        Route::controller(RoleController::class)->group(function(){
            Route::prefix('groups')->group(function() {
                Route::get('index', 'index')->name('user_groups.index');
                Route::post('save', 'store')->can('create', Role::class)->name('user_groups.save');
                Route::put('update/{role}', 'update')->can('update', 'role')->name('user_groups.update');
                Route::delete('delete/{role}', 'destroy')->can('delete', 'role')->name('user_groups.delete');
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
    });

    //Route for settings
    Route::get('/settings', function() {
        return view('settings');
    })->name('settings');

});




//route to migrate database for new use
Route::get('/seed-fresh', function() {
    Artisan::call('migrate:fresh --seed --seeder=DatabaseSeeder');
});