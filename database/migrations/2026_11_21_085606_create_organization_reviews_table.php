<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_application_id')
                ->unique()
                ->constrained('activity_applications')
                ->cascadeOnDelete();

            $table->foreignId('organization_profile_id')
                ->constrained('organization_profiles')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');
            $table->text('review')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_reviews');
    }
};
