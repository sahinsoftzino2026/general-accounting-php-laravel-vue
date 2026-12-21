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
        Schema::create('companies', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('code')->unique();
        $table->foreignId('currency_id')->constrained();
        $table->string('logo_path')->nullable();
        $table->string('favicon_path')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('country')->nullable();
        $table->string('district')->nullable();
        $table->string('thana_upazila')->nullable();
        $table->string('post_code')->nullable();
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
