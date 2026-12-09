<?php

use App\Http\Controllers\AssemblyController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TaxaminerController;
use App\Http\Controllers\TaxonController;
use App\Http\Controllers\WiggleTrackController;
use App\Http\Middleware\GnomReadOnly;
use Illuminate\Http\Request;

Route::middleware(['auth:sanctum', GnomReadOnly::class])->group(function () {
    Route::put('/taxon/{taxonID}/add-geodata', [TaxonController::class, 'uploadGeoData']);
    Route::post('/assembly/create', [AssemblyController::class, 'uploadAssembly']);
    Route::post('/assembly/import-annotation', [AssemblyController::class, 'uploadAnnotation']);
    Route::post('/assembly/import-repeatmasker', [AssemblyController::class, 'uploadRepeatmasker']);
    Route::post('/assembly/import-busco', [AssemblyController::class, 'uploadBusco']);
    Route::post('/assembly/import-fcat', [AssemblyController::class, 'uploadFcat']);
    Route::post('/assembly/import-taxaminer', [TaxaminerController::class, 'uploadTaxaminer']);
    Route::post('/assembly/import-coverage', [AssemblyController::class, 'uploadCoverage'])->name('uploadCoverage');
    Route::post('/assembly/import-bigwig', [WiggleTrackController::class, 'importWiggleTrack'])->name('uploadBigwig');

    Route::get('/jobs/{id}/to-assembly', [JobController::class, 'map_job_to_assembly']);
});

Route::middleware('auth:sanctum')->get('/token-info', function (Request $request) {
    $token = $request->user()->currentAccessToken();

    return response()->json([
        'name' => $token->name,
        'abilities' => $token->abilities,
    ]);
});

Route::middleware('auth:sanctum')->get('/jobs/{id}', [JobController::class, 'status']);

// require __DIR__.'/auth.php';
