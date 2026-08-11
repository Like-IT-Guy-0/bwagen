<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $connection = config('audit.drivers.database.connection', config('database.default'));
        $table = config('audit.drivers.database.table', 'audits');

        Schema::connection($connection)->create($table, function (Blueprint $table) {

            $morphPrefix = config('audit.user.morph_prefix', 'user');

            $table->bigIncrements('id');
            $table->string($morphPrefix . '_type')->nullable(); // User's type (e.g., App\Models\User)
            $table->string($morphPrefix . '_id', 50)->nullable(); // User's ID
            $table->string('event'); // Action/event name
            $table->string('auditable_type'); // Auditable model's type (e.g., App\Models\YourModel)
            $table->string('auditable_id', 50); // Auditable model's ID (varchar 50 instead of integer)
            $table->text('old_values')->nullable(); // Old data (JSON-encoded)
            $table->text('new_values')->nullable(); // New data (JSON-encoded)
            $table->text('url')->nullable(); // Request URL
            $table->ipAddress('ip_address')->nullable(); // Request IP
            $table->string('user_agent', 1023)->nullable(); // User agent
            $table->string('tags')->nullable(); // Tags for filtering audits
            $table->timestamps();

            // Indexes for querying
            $table->index([$morphPrefix . '_id', $morphPrefix . '_type']);
            $table->index(['auditable_id', 'auditable_type']); // Index for auditable columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $connection = config('audit.drivers.database.connection', config('database.default'));
        $table = config('audit.drivers.database.table', 'audits');

        Schema::connection($connection)->drop($table);
    }
}
