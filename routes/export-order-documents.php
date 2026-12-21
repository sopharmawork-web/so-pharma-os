<?php

use App\Http\Controllers\ExportOrderDocumentsController as Docs;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('projects/{project}/export-documents')->where(['project'=>'[0-9]+'])->group(function () {
    Route::get('/', [Docs::class, 'show'])->name('export-documents.show');
    Route::post('/quote', [Docs::class, 'quote'])->name('export-documents.quote');
    Route::post('/approve', [Docs::class, 'approve'])->name('export-documents.approve');
    Route::post('/acceptance', [Docs::class, 'acceptance'])->name('export-documents.acceptance');
    Route::post('/proforma', [Docs::class, 'proforma'])->name('export-documents.proforma');
    Route::post('/invoice-reference', [Docs::class, 'invoice'])->name('export-documents.invoice');
    Route::get('/invoice-file', [Docs::class, 'download'])->name('export-documents.download');
    Route::get('/print/{kind}', [Docs::class, 'printable'])->whereIn('kind', ['quote', 'proforma'])->name('export-documents.print');
});
