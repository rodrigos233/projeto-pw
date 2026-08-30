<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if the 'user_id' column doesn't exist before adding it
        if (!Schema::hasColumn('empregos', 'user_id')) {
            Schema::table('empregos', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id'); // Add the user_id column
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Add foreign key constraint
            });
        }
    }

    public function down()
    {
        // Check if the 'user_id' column exists before dropping it
        if (Schema::hasColumn('empregos', 'user_id')) {
            Schema::table('empregos', function (Blueprint $table) {
                $table->dropForeign(['user_id']); // Drop the foreign key
                $table->dropColumn('user_id'); // Drop the user_id column
            });
        }
    }
};
