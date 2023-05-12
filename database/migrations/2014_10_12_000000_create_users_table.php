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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->string('ar_full_name');
            $table->string('en_full_name');
            $table->boolean('gender');
            $table->string('personal_image')->default('/images/avatar_image.png');
            $table->string('alternate_personal_image')->default('/images/avatar_image.png');
            $table->json('university_statrt_date');
            $table->json('graduation_date');
            $table->json('volunteer_date');
            $table->char('volunteer_semester', 1)->default(0);
            $table->longText('skills_and_talents')->nullable();
            $table->longText('experiences')->nullable();
            $table->string('user_name')->uniqid();
            $table->string('mobile_phone')->uniqid();
            $table->string('facebook_account')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_hold_volunteer_certificate')->default(0);
            
            $table->unsignedBigInteger('faculty_id')->nullable()
            ->references('id')
            ->on('faculties')
            ->onDelete('cascade');

            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
