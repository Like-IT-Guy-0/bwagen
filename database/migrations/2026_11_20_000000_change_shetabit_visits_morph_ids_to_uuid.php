<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shetabit_visits', function (Blueprint $table) {
            $table->uuid('visitor_id')->nullable()->change();
            $table->uuid('visitable_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('shetabit_visits', function (Blueprint $table) {
            $table->unsignedBigInteger('visitor_id')->nullable()->change();
            $table->unsignedBigInteger('visitable_id')->nullable()->change();
        });
    }
};