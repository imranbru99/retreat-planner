<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retreat_plans', function (Blueprint $table) {
            $table->id();
            $table->string('retreat_name');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('center_name');
            $table->string('teacher_name');
            $table->boolean('silent')->default(false);
            $table->unsignedInteger('seats_open')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retreat_plans');
    }
};
