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
        Schema::create('filled_forms_fields', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_checked')->nullable();
            $table->string('text_value')->nullable();
            $table->string('numeric_value')->nullable();
            $table->string('date_time_value')->nullable();

            $table->unsignedBigInteger('filled_form_id')
            ->references('id')
            ->on('filled_forms')
            ->onDelete('cascade');

            $table->unsignedBigInteger('form_field_id')
            ->references('id')
            ->on('form_fields')
            ->onDelete('cascade');

            $table->unsignedBigInteger('selected_option_id')
            ->references('id')
            ->on('options')
            ->onDelete('cascade')->nullable();

            $table->unsignedBigInteger('user_id')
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
        Schema::dropIfExists('filled_form_fields');
    }
};
