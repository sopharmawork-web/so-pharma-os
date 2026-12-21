<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('export_order_documents', function (Blueprint $t) {
            $t->foreignId('project_id')->primary()->constrained('projects')->restrictOnDelete();
            $t->string('service_type', 20);
            $t->string('paperwork', 12);
            $t->json('quote');
            $t->foreignId('prepared_by')->constrained('users')->restrictOnDelete();
            $t->timestamp('quote_approved_at')->nullable();
            $t->foreignId('quote_approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('accepted_at')->nullable();
            $t->foreignId('accepted_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->string('acceptance_reference', 255)->nullable();
            $t->timestamp('proforma_at')->nullable();
            $t->foreignId('proforma_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->string('invoice_number', 80)->nullable();
            $t->string('invoice_key', 160)->nullable()->unique();
            $t->date('invoice_date')->nullable();
            $t->string('invoice_path', 255)->nullable();
            $t->timestamp('invoice_recorded_at')->nullable();
            $t->foreignId('invoice_recorded_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_order_documents');
    }
};
