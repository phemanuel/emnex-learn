<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_401d1e238f76f7a2a8f1');
            $table->string('name');
            $table->foreignId('background_id')->nullable();
            $table->json('layout');
            $table->string('status')->default('draft');
            $table->foreign(['tenant_id', 'background_id'], 'fk_5b8d624cae7483b64c28')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('certificate_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_93357baedddf1695194d');
            $table->foreignId('certificate_template_id');
            $table->foreignId('course_id')->nullable();
            $table->foreignId('examination_id')->nullable();
            $table->json('conditions');
            $table->foreign(['tenant_id', 'certificate_template_id'], 'fk_df674a5a811515565946')->references(['tenant_id', 'id'])->on('certificate_templates')->restrictOnDelete();
            $table->foreign(['tenant_id', 'course_id'], 'fk_891ba609936d4198f71d')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'examination_id'], 'fk_6a37ac0eaae1ac3db9e4')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1e54e0bc7f0a65da32f2');
            $table->foreignId('certificate_template_id');
            $table->foreignId('membership_id');
            $table->foreignId('enrollment_id')->nullable();
            $table->foreignId('exam_result_id')->nullable();
            $table->string('serial');
            $table->string('verification_token');
            $table->string('recipient_name');
            $table->dateTime('issued_at');
            $table->json('snapshot');
            $table->foreign(['tenant_id', 'certificate_template_id'], 'fk_332bded251302fa23929')->references(['tenant_id', 'id'])->on('certificate_templates')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_ff2cee0ed499ac191ac2')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_aa45e500f0658b143e89')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_result_id'], 'fk_5c9855f0175729a4a6f2')->references(['tenant_id', 'id'])->on('exam_results')->restrictOnDelete();
            $table->unique(['serial'], 'uq_036acc5de3ec95260f51');
            $table->unique(['verification_token'], 'uq_ecdc9f16d559dc2c24aa');
            $table->timestamps();
        });

        Schema::create('certificate_revocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9d47534865e3a1e4de4d');
            $table->foreignId('certificate_id');
            $table->foreignId('membership_id');
            $table->text('reason');
            $table->dateTime('revoked_at');
            $table->foreign(['tenant_id', 'certificate_id'], 'fk_e24f04d6b14da182fa0f')->references(['tenant_id', 'id'])->on('certificates')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_52bb92a226a63b5eb1dd')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'certificate_id'], 'uq_e24f04d6b14da182fa0f');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_revocations');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('certificate_rules');
        Schema::dropIfExists('certificate_templates');
    }
};
