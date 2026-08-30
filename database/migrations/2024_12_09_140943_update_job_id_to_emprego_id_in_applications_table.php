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
        Schema::table('applications', function (Blueprint $table) {
            // Check if the 'emprego_id' column exists, and only add it if necessary
            if (!Schema::hasColumn('applications', 'emprego_id')) {
                $table->unsignedBigInteger('emprego_id');
                $table->foreign('emprego_id')->references('id')->on('empregos')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['emprego_id']);
            $table->dropColumn('emprego_id');
        });
    }
};
