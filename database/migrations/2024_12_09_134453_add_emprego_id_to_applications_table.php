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
            $table->unsignedBigInteger('emprego_id')->after('user_id'); // Add the emprego_id column
            $table->foreign('emprego_id')->references('id')->on('empregos')->onDelete('cascade'); // Add foreign key
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['emprego_id']); // Drop foreign key
            $table->dropColumn('emprego_id'); // Drop the column
        });
    }
};
