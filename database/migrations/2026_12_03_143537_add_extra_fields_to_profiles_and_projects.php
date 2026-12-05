<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('profiles', function (Blueprint $table) {
        $table->string('avatar')->nullable()->after('full_name');
        $table->string('cv_file')->nullable()->after('avatar');
        $table->string('location', 100)->default('Bandung, Indonesia')->after('bio');
        $table->string('years_experience', 10)->default('01')->after('location');
    });

    Schema::table('projects', function (Blueprint $table) {
        $table->string('year', 10)->default('2026')->after('category');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles_and_projects', function (Blueprint $table) {
            //
        });
    }
};
