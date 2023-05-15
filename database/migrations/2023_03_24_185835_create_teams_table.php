<?php

use App\Enums\TeamStatusEnum;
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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('members_count')->default(0);
            $table->json('academic_year');

            $table->unsignedBigInteger('subject_id')
            ->references('id')
            ->on('subjects')
            ->onDelete('cascade');

            $table->integer('status')->default(TeamStatusEnum::Active);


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
        Schema::dropIfExists('teams');
    }
};
