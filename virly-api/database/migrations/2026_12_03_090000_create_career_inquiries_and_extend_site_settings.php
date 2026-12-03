<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 20)->unique();
            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('sender_role')->nullable();
            $table->string('organization')->nullable();
            $table->enum('category', ['Kontrak', 'Karier'])->default('Kontrak')->index();
            $table->string('engagement_type')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->enum('status', ['pending', 'draft', 'replied'])->default('pending')->index();
            $table->text('reply_draft')->nullable();
            $table->text('reply_message')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamp('sla_due_at')->nullable()->index();
            $table->decimal('response_hours', 6, 2)->nullable();
            $table->boolean('is_sla_met')->nullable();
            $table->string('source', 30)->default('public_web');
            $table->timestamps();
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->unsignedInteger('sla_target_hours')->default(24)->after('social_instagram');
            $table->unsignedInteger('sla_warning_hours')->default(6)->after('sla_target_hours');
            $table->boolean('sla_auto_notify')->default(true)->after('sla_warning_hours');
            $table->string('whatsapp_number', 30)->default('6282286524212')->after('sla_auto_notify');
            $table->string('ga_measurement_id', 60)->nullable()->after('whatsapp_number');
            $table->boolean('open_for_opportunities')->default(true)->after('ga_measurement_id');
            $table->boolean('show_contact_form')->default(true)->after('open_for_opportunities');
            $table->string('portfolio_theme', 20)->default('light')->after('show_contact_form');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'sla_target_hours',
                'sla_warning_hours',
                'sla_auto_notify',
                'whatsapp_number',
                'ga_measurement_id',
                'open_for_opportunities',
                'show_contact_form',
                'portfolio_theme',
            ]);
        });

        Schema::dropIfExists('career_inquiries');
    }
};
