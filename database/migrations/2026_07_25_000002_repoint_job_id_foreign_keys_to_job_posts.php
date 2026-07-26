<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropForeign(['job_id']);
        });
        Schema::table('job_applications', function (Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('job_posts')->cascadeOnDelete();
        });

        Schema::table('saved_jobs', function (Blueprint $table) {
            $table->dropForeign(['job_id']);
        });
        Schema::table('saved_jobs', function (Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('job_posts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropForeign(['job_id']);
        });
        Schema::table('job_applications', function (Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('jobs')->cascadeOnDelete();
        });

        Schema::table('saved_jobs', function (Blueprint $table) {
            $table->dropForeign(['job_id']);
        });
        Schema::table('saved_jobs', function (Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('jobs')->cascadeOnDelete();
        });
    }
};
