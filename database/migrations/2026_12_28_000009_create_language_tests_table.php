<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('language_tests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('language', 50);
            $table->string('test_type', 50);
            $table->text('description')->nullable();
            $table->date('test_date');
            $table->time('start_time');
            $table->string('location');
            $table->decimal('fee', 12, 2);
            $table->integer('quota');
            $table->date('registration_deadline');
            $table->string('status', 20)->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('language_tests');
    }
};
