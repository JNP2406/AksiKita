<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->foreignId('volunteer_profile_id')
                ->constrained('volunteer_profiles')
                ->cascadeOnDelete();

            $table->text('motivation')->nullable();
            $table->text('requirement_answer')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'absent',
                'completed'
            ])->default('pending');

            $table->text('assigned_task')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('attendance_confirmed_at')->nullable();

            $table->timestamps();

            $table->unique([
                'activity_id',
                'volunteer_profile_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_applications');
    }
};
