<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_rate_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->decimal('freight_rate', 12, 2);
            $table->decimal('insurance_rate', 8, 6);
            $table->decimal('customs_duty_rate', 8, 6);
            $table->decimal('port_handling', 12, 2);
            $table->decimal('tax_rate', 8, 6);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_rate_settings');
    }
};
