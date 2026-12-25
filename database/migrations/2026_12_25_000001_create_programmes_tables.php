<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category')->default('weekly'); // weekly | special
            $table->string('day_of_week')->nullable();
            $table->string('default_start_time');
            $table->string('default_location');
            $table->string('eyebrow')->nullable();
            $table->string('detail_heading')->nullable();
            $table->text('detail_body')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('programme_occurrences', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete();
            $table->date('occurrence_date');
            $table->string('start_time');
            $table->string('location');
            $table->text('change_note')->nullable();
            $table->boolean('is_override')->default(false);
            $table->string('status')->default('scheduled'); // scheduled | needs_review | cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_occurrences');
        Schema::dropIfExists('programmes');
    }
};
