<?php

use App\Enums\UserVolunteerStatusEnum;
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
        Schema::create('users_volunteer_years', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');

            $table->unsignedBigInteger('volunteer_year_id')
            ->references('id')
            ->on('volunteer_years')
            ->onDelete('cascade');

            $table->integer('status')->default(UserVolunteerStatusEnum::Active);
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
        Schema::dropIfExists('user_volunteer_years');
    }
};
