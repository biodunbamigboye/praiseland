<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('church_settings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('venue_address')->nullable();
            $table->string('directions_url', 500)->nullable();
            $table->string('facebook_page_url', 500)->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('story_body')->nullable();
            $table->text('mission_body')->nullable();
            $table->text('beliefs_body')->nullable();
            $table->string('pastor_name')->default('Prophet Julius Aransola');
            $table->string('pastor_role')->default('Lead pastor');
            $table->text('pastor_bio')->nullable();
            $table->string('pastor_image')->nullable();
            $table->timestamps();
        });

        Schema::create('visit_plans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('planned_date')->nullable();
            $table->unsignedTinyInteger('guests_count')->default(1);
            $table->boolean('bringing_children')->default(false);
            $table->text('notes')->nullable();
            $table->string('status')->default('upcoming'); // upcoming | contacted | attended
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_plans');
        Schema::dropIfExists('church_settings');
    }
};
