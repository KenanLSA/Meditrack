<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\MedicalCertificateController;
use App\Http\Controllers\Api\MedicalReportController;
use App\Http\Controllers\Api\MedicalTestsController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PrescriptionController;
use App\Http\Controllers\Api\UserManagementController;
use App\Models\MedicalReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/v1/patients')
    ->controller(PatientController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/store', 'store');
        Route::delete('/{patient}/delete', 'destroy');
        Route::patch('/{patient}/update', 'update');

        Route::get('/{patient}/attachments', 'get_attachments');
        Route::get('/{patient}/attachments/{attachment}/download', 'download_attachment');
        Route::post('/{patient}/attachments/upload', 'add_attachment');
        Route::get('/{patient}/appointments', 'get_appointments');
        Route::get('/{patient}/medical_certificates', 'get_medical_certificates');
        Route::get('/{patient}/prescriptions', 'get_prescriptions');
    }
);

Route::get('/v1/prescriptions/{prescription}/export', [ExportController::class, 'prescription']);

Route::prefix('/v1/master-data')
    ->group(function () {

        Route::prefix('/medical-tests')
            ->controller(MedicalTestsController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store');
                Route::put('/{test}/update', 'update');
                Route::delete('/{test}/deactivate', 'deactivate');
        });

        Route::prefix('/locations')
            ->controller(LocationController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store');
                Route::put('/{location}/update', 'update');
                Route::delete('/{location}/deactivate', 'deactivate');
        });

    }
);

Route::prefix('/v1/users')
    ->controller(UserManagementController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/register', 'store');
        Route::delete('/{user}/delete', 'destroy');
    }
);

Route::prefix('/v1/appointments')
    ->controller(AppointmentController::class)
    ->name('appointments.')
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/store', 'store');
        Route::get('/{appointment}', 'detail');
        Route::put('/{appointment}/update', 'update');
        Route::patch('/{appointment}/set_status', 'set_status');
        Route::delete('/{appointment}/destroy', 'destroy');
    }
);

Route::prefix('/v1/invoices')
    ->name('invoices.')
    ->group(function () {
        Route::get('/{appointment}', [InvoiceController::class, 'index']);
        Route::post('/', [InvoiceController::class, 'store']);
        Route::get('/{invoice}/export', [ExportController::class, 'export_invoice']);
        Route::put('/{invoice}', [InvoiceController::class, 'update']);
    }
);

Route::prefix('/v1/prescriptions')
    ->controller(PrescriptionController::class)
    ->group(function () {
        Route::get('/{appointment}', 'index');
        Route::post('/store', 'store');
        Route::put('/{prescription}', 'update');
    }
);

Route::prefix('/v1/medical_certificates')
    ->group(function () {
        Route::get('/{appointment}', [MedicalCertificateController::class, 'index']);
        Route::post('/{appointment}/store', [MedicalCertificateController::class,'store']);
        Route::put('/{medical_certificate}', [MedicalCertificateController::class, 'update']);
        Route::get('/{medical_certificate}/export', [ExportController::class, 'export_medical_certificate']);
    }
);

Route::prefix('/v1/medical_reports')
    ->controller(MedicalReportController::class)
    ->group(function () {
        Route::get('/{appointment}', 'index');
        Route::post('/{appointment}/store', 'store');
        Route::put('/{medical_report}', 'update');
    }
);

Route::get('/v1/medical_reports/{medical_report}/export', [ExportController::class, 'medical_report']);

Route::prefix('/v1/consultations')
    ->controller(ConsultationController::class)
    ->group(function () {
        Route::get('/{appointment}', 'index');
        Route::post('/', 'store');
        Route::get('/{consultation}/export', 'export_to_pdf');
        Route::put('/{consultation}', 'update');
        Route::get('/for_patient/{patient_id}', 'get_all_for_patient');
    }
);

Route::prefix('/v1/dashboard')
    ->controller(DashboardController::class)
    ->group(function () {
        Route::get('/stats', 'stats');
        Route::get('/latest_appointments', 'latest_appointments');
    }
);