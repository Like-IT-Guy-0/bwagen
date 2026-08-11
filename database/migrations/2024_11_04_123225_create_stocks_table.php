<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('country');
            $table->string('category');
            $table->uuid('make_id')->nullable();
            $table->uuid('model_id')->nullable();
            $table->uuid('package_id')->nullable();
            $table->string('color');
            $table->string('fuel');
            $table->string('registration_month')->nullable();
            $table->string('registration_year')->nullable();
            $table->string('manufacture_month')->nullable();
            $table->string('manufacture_year')->nullable();
            $table->string('steering');
            $table->string('transmission');
            $table->string('drive');
            $table->string('chassis_number')->nullable();
            $table->decimal('price', 15, 2);
            $table->integer('mileage')->nullable();
            $table->string('engine_stock')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->integer('seats')->nullable();
            $table->integer('doors')->nullable();
            $table->string('stock_action')->nullable();
            $table->string('body')->nullable();
            $table->string('title_image')->nullable();
            $table->json('standard_features')->nullable(); // For storing multiple features as JSON
            $table->json('images')->nullable();
            //Common Columns
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->tinyInteger('status')->nullable()->default('1');
            $table->softDeletes();
            $table->timestamps();
            //Common Columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stocks');
    }
}
