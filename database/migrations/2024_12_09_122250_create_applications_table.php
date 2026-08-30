<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id'); // Foreign key for jobs
            $table->unsignedBigInteger('user_id'); // Foreign key for candidates
            $table->string('status')->default('pending'); // Status: pending, accepted, rejected
            $table->text('cover_letter')->nullable(); // Optional cover letter
            $table->timestamps();

            $table->foreign('job_id')->references('id')->on('empregos')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
