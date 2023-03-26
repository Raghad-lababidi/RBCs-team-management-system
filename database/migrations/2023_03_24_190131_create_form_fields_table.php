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
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('index');
            $table->boolean('is_optional')->default(0);

            $table->unsignedBigInteger('field_type_id')
            ->references('id')
            ->on('field_types')
            ->onDelete('cascade');

            $table->unsignedBigInteger('form_group_id')
            ->references('id')
            ->on('form_groups')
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
        Schema::dropIfExists('form_fields');
    }
};
