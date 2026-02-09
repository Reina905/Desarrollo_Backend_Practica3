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
        Schema::table('users', function (Blueprint $table) {
            $table->string('lastname')->after('name');
            $table->date('birth_date')->after('lastname');
            $table->string('dui', 12)->unique()->after('birth_date');
            $table->string('phone_number')->after('dui');
            $table->date('hiring_date')->default(DB::raw('CURRENT_DATE'))->after('phone_number');
            $table->string('username')->unique()->after('hiring_date');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('lastname');
            $table->dropColumn('username');
            $table->dropColumn('hiring_date');
            $table->dropColumn('dui');
            $table->dropColumn('phone_number');
            $table->dropColumn('birth_date');
            $table->dropSoftDeletes();
        });
    }
};
