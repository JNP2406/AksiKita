<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_profile_id')
                ->constrained('organization_profiles')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->string('location');

            $table->date('activity_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->unsignedInteger('quota');
            $table->unsignedTinyInteger('minimum_age')->nullable();
            $table->text('requirements')->nullable();

            $table->string('image')->nullable();

            $table->enum('status', [
                'draft',
                'published',
                'completed',
                'cancelled'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
