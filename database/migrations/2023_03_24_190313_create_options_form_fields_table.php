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
        Schema::create('options_form_fields', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('form_field_id')
            ->references('id')
            ->on('form_fields')
            ->onDelete('cascade');
            
            $table->unsignedBigInteger('option_id')
            ->references('id')
            ->on('options')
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
        Schema::dropIfExists('option_form_fields');
    }
};
