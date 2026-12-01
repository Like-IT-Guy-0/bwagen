<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('import_cost_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->float('vehicle_price')->nullable();
            $table->string('destination_country')->nullable();
            $table->string('destination_port')->nullable();
            $table->float('freight')->nullable();
            $table->float('insurance')->nullable();
            $table->float('customs_duty')->nullable();
            $table->float('port_handling')->nullable();
            $table->float('taxes')->nullable();
            $table->float('total_landed_cost')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('user_id')->nullable();
            $table->timestamps();

            // Indexes for querying
            $table->index(['user_id', 'created_at']);
            $table->index('destination_country');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('import_cost_histories');
    }
};