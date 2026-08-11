<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contact_forms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 40); // Name with max length of 25
            $table->string('email', 40); // Email (255 is default max length for string)
            $table->string('phone', 25)->nullable(); // Phone with max length of 12, nullable
            $table->string('make_id', 70)->nullable(); // Website with max length of 70, nullable
            $table->string('model_id', 70)->nullable(); // Website with max length of 70, nullable
            $table->string('package_id', 70)->nullable(); // Website with max length of 70, nullable
            $table->text('message'); // Message as text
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
        Schema::dropIfExists('contact_forms');
    }
}
