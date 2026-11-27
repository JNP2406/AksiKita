<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('organization_profile_id')
                ->constrained('organization_profiles')
                ->restrictOnDelete();

            $table->enum('reason', [
                'fraud',
                'inappropriate_behavior',
                'misleading_information',
                'other'
            ]);

            $table->text('description');
            $table->string('evidence_path')->nullable();

            $table->enum('status', [
                'pending',
                'reviewed',
                'resolved',
                'dismissed'
            ])->default('pending');

            $table->text('admin_notes')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_reports');
    }
};