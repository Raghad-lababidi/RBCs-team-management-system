<?php

use App\Enums\UserTeamStatusEnum;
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
        Schema::create('users_teams', function (Blueprint $table) {
            $table->id();
            $table->integer('points_count')->default(0);
            $table->string('job_title')->nullable();
            $table->integer('status')->default(UserTeamStatusEnum::Active);
            $table->boolean('is_leader')->default(0);

            $table->unsignedBigInteger('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');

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
        Schema::dropIfExists('user_teams');
    }
};
