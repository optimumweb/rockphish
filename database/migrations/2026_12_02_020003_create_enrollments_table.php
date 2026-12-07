<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->uuid()->index();                     // the per-person unique URL token
            $table->integer('training_id')->unsigned()->index();
            $table->integer('email_id')->unsigned()->nullable()->index(); // phishing email they failed, if any
            $table->string('target_email')->index();
            $table->string('target_name')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
            $table->unsignedTinyInteger('score')->nullable();   // best quiz score, percent
            $table->boolean('passed')->nullable()->index();
            $table->unsignedInteger('attempts')->default(0);    // number of quiz attempts
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
