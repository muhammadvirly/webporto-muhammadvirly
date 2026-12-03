<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('video_path');
            $t->boolean('is_active')->default(true)->index();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->timestamps();
        });

        Schema::create('assets_3d', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->enum('category', ['Karakter', 'Property/Prop', 'Environment', 'Kendaraan/Senjata'])->index();
            $t->text('description')->nullable();
            $t->enum('display_mode', ['image', 'sketchfab'])->default('image')->index();
            $t->string('image_path')->nullable();
            $t->string('sketchfab_uid')->nullable();
            $t->boolean('is_active')->default(true)->index();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->timestamps();
        });

        Schema::create('pipeline_steps', function (Blueprint $t) {
            $t->id();
            $t->string('step_number', 2)->default('09')->index();
            $t->string('title');
            $t->string('description', 160);
            $t->json('tools');
            $t->json('tags');
            $t->string('icon', 50)->default('auto_awesome');
            $t->string('accent_color', 20)->default('orange');
            $t->boolean('is_active')->default(true)->index();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->enum('category', ['3D Visualization', '3D Game Dev', 'Computer Vision', 'Web Dev', '2D & 3D Animation'])->default('3D Visualization')->index();
            $t->string('title');
            $t->string('role')->default('3D Generalist');
            $t->string('description', 280);
            $t->string('thumbnail_path')->nullable();
            $t->json('tech_stack');
            $t->boolean('is_published')->default(true)->index();
            $t->boolean('is_featured')->default(true)->index();
            $t->json('notify_channels')->nullable();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('pipeline_steps');
        Schema::dropIfExists('assets_3d');
        Schema::dropIfExists('hero_slides');
    }
};