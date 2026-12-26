<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('students', 'image')) {
            return; // image column already irukku, onnum pannanum
        }

        if (Schema::hasColumn('students', 'photo')) {
            Schema::table('students', function (Blueprint $table) {
                $table->renameColumn('photo', 'image');
            });
        } else {
            Schema::table('students', function (Blueprint $table) {
                $table->string('image')->nullable()->after('year');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('students', 'image')) {
            Schema::table('students', function (Blueprint $table) {
                $table->renameColumn('image', 'photo');
            });
        }
    }
};