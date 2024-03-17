<?php

use App\Http\Controllers\Patients\PatientController;
use App\Http\Controllers\Patients\VisitingRecordController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Users\RoleController;
use App\Models\Role;
use App\Models\User;
use App\Models\VisitingRecord;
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
    });

    //Users routes || Routes using users prefix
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