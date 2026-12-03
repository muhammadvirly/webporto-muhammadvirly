<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('profile_avatar_path')->nullable();
            $table->string('profile_name')->default('Muhammad Virly');
            $table->string('profile_role')->default('3D Artist & Animator');
            $table->string('profile_availability')->default('Tersedia untuk Proyek & Kerja Sama');
            $table->string('profile_email')->default('admin@gmail.com');
            $table->string('profile_location')->default('Padang / Remote');
            $table->string('profile_joined_period')->default('Bergabung Sejak 2023');
            $table->string('profile_skills')->default('3D Modeling, Rigging, Lighting & Rendering');
            $table->text('profile_bio')->nullable();

            $table->string('social_artstation')->nullable();
            $table->string('social_sketchfab')->nullable();
            $table->string('social_github')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_instagram')->nullable();

            $table->string('hero_background')->nullable();
            $table->string('showcase_video_file')->nullable();
            $table->string('showcase_video_url')->nullable();
            $table->string('showcase_title')->nullable();
            $table->text('showcase_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
