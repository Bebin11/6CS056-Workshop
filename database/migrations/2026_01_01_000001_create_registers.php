<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $row) {
            $row->id();
            $row->string('name');
            $row->text('description')->nullable();
            $row->unsignedInteger('duration');
            $row->decimal('fee', 12, 2);
            $row->string('difficulty', 10);
            $row->boolean('is_active')->default(false);
            $row->timestamps();
        });
        Schema::create('students', function (Blueprint $row) {
            $row->id();
            $row->string('name');
            $row->string('email')->unique();
            $row->string('phone', 20);
            $row->text('address')->nullable();
            $row->date('date_of_birth')->nullable();
            $row->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('courses');
    }
};
