<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained()->cascadeOnDelete();
    $table->foreignId('fiscal_year_id')->constrained();
    $table->foreignId('voucher_type_id')->constrained();
    $table->string('voucher_no');
    $table->date('voucher_date');
    $table->string('reference_no')->nullable();
    $table->text('narration');
    $table->string('attachment_path')->nullable();
    $table->string('status')->default('draft');
    $table->foreignId('created_by')->constrained('users');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
