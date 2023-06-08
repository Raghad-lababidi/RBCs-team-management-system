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
        Schema::create('university_faculties', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('university_id')
            ->references('id')
            ->on('universities')
            ->onDelete('cascade');

            $table->unsignedBigInteger('faculty_id')
            ->references('id')
            ->on('faculties')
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
        Schema::dropIfExists('university_faculties');
    }
};
