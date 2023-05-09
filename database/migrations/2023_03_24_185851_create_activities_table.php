<?php

use App\Enums\ActivityStatusEnum;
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
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description');
            $table->date('expected_start_date');
            $table->date('actual_start_date')->nullable();
            $table->date('expected_end_date');
            $table->date('actual_end_date')->nullable();
            $table->integer('status')->default(ActivityStatusEnum::ToDo);

            $table->unsignedBigInteger('team_id')
            ->references('id')
            ->on('teams')
            ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activities');
    }
};
