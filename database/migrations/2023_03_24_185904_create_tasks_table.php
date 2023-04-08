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
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->integer('index');
            $table->string('type');
            $table->date('expected_start_date')->nullable();
            $table->integer('days_needed_count');
            $table->date('expected_end_date');
            $table->date('actual_end_date')->nullable();
            $table->string('note')->nullable();
            $table->string('status');

            $table->unsignedBigInteger('activity_id')
            ->references('id')
            ->on('activities')
            ->onDelete('cascade');

            $table->unsignedBigInteger('user_id')->nullable()
            ->references('id')
            ->on('users')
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
        Schema::dropIfExists('tasks');
    }
};
