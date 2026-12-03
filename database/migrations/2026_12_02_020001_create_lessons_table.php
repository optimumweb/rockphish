<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->integer('training_id')->unsigned()->index();
            $table->string('title');
            $table->longText('body')->nullable();      // HTML learning material
            $table->string('video_url')->nullable();    // YouTube/Vimeo/MP4 URL
            $table->integer('position')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
