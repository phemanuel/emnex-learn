<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_45e6221de75f9b7dd198');
            $table->foreignId('membership_id');
            $table->string('candidate_number');
            $table->foreignId('photo_id')->nullable();
            $table->json('extra')->nullable();
            $table->string('status')->default('active');
            $table->foreign(['tenant_id', 'membership_id'], 'fk_01f99b8a12f86ef1cbde')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'photo_id'], 'fk_95f47d37a8a148e4f614')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'membership_id'], 'uq_01f99b8a12f86ef1cbde');
            $table->unique(['tenant_id', 'candidate_number'], 'uq_11882d8cd8a294790bf8');
            $table->timestamps();
        });

        Schema::create('candidate_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_a17616d0a8aa82949ff0');
            $table->string('name');
            $table->string('code');
            $table->text('description')->nullable();
            $table->unique(['tenant_id', 'code'], 'uq_dbc6feb6079a3c07c124');
            $table->timestamps();
        });

        Schema::create('candidate_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_7eb59d4d99ff95c79fcd');
            $table->foreignId('candidate_group_id');
            $table->foreignId('candidate_profile_id');
            $table->foreign(['tenant_id', 'candidate_group_id'], 'fk_832765a60c22ac4f0248')->references(['tenant_id', 'id'])->on('candidate_groups')->restrictOnDelete();
            $table->foreign(['tenant_id', 'candidate_profile_id'], 'fk_298d24b8e3b6736f871d')->references(['tenant_id', 'id'])->on('candidate_profiles')->restrictOnDelete();
            $table->unique(['tenant_id', 'candidate_group_id', 'candidate_profile_id'], 'uq_1461375871634ade7adb');
            $table->timestamps();
        });

        Schema::create('academic_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ba2c34de145080f0daec');
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status')->default('draft');
            $table->unique(['tenant_id', 'name'], 'uq_8ef182ae8c11cc1b9a8d');
            $table->timestamps();
        });

        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_04bef83e45f169a242f7');
            $table->foreignId('academic_session_id');
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->foreign(['tenant_id', 'academic_session_id'], 'fk_8b69b229f90646c542eb')->references(['tenant_id', 'id'])->on('academic_sessions')->restrictOnDelete();
            $table->unique(['tenant_id', 'academic_session_id', 'name'], 'uq_fc41dc7fb83f039d3bb3');
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c34ffd34533c783a1741');
            $table->string('code');
            $table->string('name');
            $table->string('status')->default('active');
            $table->unique(['tenant_id', 'code'], 'uq_e34a233bf131b7af4d95');
            $table->timestamps();
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9bf7149a1e85b77369a3');
            $table->foreignId('subject_id');
            $table->foreignId('parent_id')->nullable();
            $table->string('name');
            $table->foreign(['tenant_id', 'subject_id'], 'fk_9c29ed5789fc612ed511')->references(['tenant_id', 'id'])->on('subjects')->restrictOnDelete();
            $table->foreign(['tenant_id', 'parent_id'], 'fk_1f0133b9b669c4800914')->references(['tenant_id', 'id'])->on('topics')->restrictOnDelete();
            $table->unique(['tenant_id', 'subject_id', 'name'], 'uq_8eda0dcc6f89903f79e8');
            $table->timestamps();
        });

        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_763450cd398080f92f74');
            $table->foreignId('subject_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('created_by_id')->nullable();
            $table->string('status')->default('active');
            $table->foreign(['tenant_id', 'subject_id'], 'fk_9f2caf7c64127362cbec')->references(['tenant_id', 'id'])->on('subjects')->restrictOnDelete();
            $table->foreign(['tenant_id', 'created_by_id'], 'fk_0cc861a55b3096eff9ed')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_011d8244f417a9a8f568');
            $table->foreignId('question_bank_id');
            $table->foreignId('topic_id')->nullable();
            $table->string('status')->default('draft');
            $table->string('difficulty')->default('medium');
            $table->foreignId('created_by_id')->nullable();
            $table->foreign(['tenant_id', 'question_bank_id'], 'fk_83f9a8536649bb4dcd08')->references(['tenant_id', 'id'])->on('question_banks')->restrictOnDelete();
            $table->foreign(['tenant_id', 'topic_id'], 'fk_9a2775fa0612f94c98ae')->references(['tenant_id', 'id'])->on('topics')->restrictOnDelete();
            $table->foreign(['tenant_id', 'created_by_id'], 'fk_76a4947eab075341e253')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->index(['tenant_id', 'status'], 'ix_81af9f27d5f6479afed6');
            $table->timestamps();
        });

        Schema::create('question_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_7517bf38835b40aad175');
            $table->foreignId('question_id');
            $table->unsignedInteger('version');
            $table->string('type');
            $table->longText('body');
            $table->longText('explanation')->nullable();
            $table->decimal('marks', 12, 4);
            $table->json('answer_key')->nullable();
            $table->json('grading_config')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->foreign(['tenant_id', 'question_id'], 'fk_e50c46ec6937d7e77cee')->references(['tenant_id', 'id'])->on('questions')->restrictOnDelete();
            $table->unique(['tenant_id', 'question_id', 'version'], 'uq_c1f2a3d29e328a8a6c80');
            $table->timestamps();
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9eea289fd61518283d51');
            $table->foreignId('question_version_id');
            $table->longText('body');
            $table->unsignedInteger('position');
            $table->boolean('is_correct')->default(false);
            $table->decimal('weight', 12, 4)->nullable();
            $table->foreign(['tenant_id', 'question_version_id'], 'fk_fb65d617294273236596')->references(['tenant_id', 'id'])->on('question_versions')->restrictOnDelete();
            $table->unique(['tenant_id', 'question_version_id', 'position'], 'uq_70efa5d640f03e0007c3');
            $table->timestamps();
        });

        Schema::create('question_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_966c068fd0d5c5e95f3d');
            $table->foreignId('question_version_id');
            $table->foreignId('media_file_id');
            $table->unsignedInteger('position')->default(0);
            $table->foreign(['tenant_id', 'question_version_id'], 'fk_c18eb350e51785ef2476')->references(['tenant_id', 'id'])->on('question_versions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_09f86f5b80b2f21cdba6')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'question_version_id', 'media_file_id'], 'uq_3954009616c4e5ca604c');
            $table->timestamps();
        });

        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_59992dd3e58e1783c09f');
            $table->string('name');
            $table->json('bands');
            $table->timestamps();
        });

        Schema::create('examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_373be819004a54f8995e');
            $table->foreignId('academic_period_id')->nullable();
            $table->foreignId('grading_scale_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();
            $table->string('mode')->default('scheduled');
            $table->string('status')->default('draft');
            $table->unsignedInteger('duration_seconds');
            $table->unsignedInteger('max_attempts')->default(1);
            $table->decimal('pass_mark', 12, 4)->default(50);
            $table->json('settings')->nullable();
            $table->foreignId('created_by_id')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->foreign(['tenant_id', 'academic_period_id'], 'fk_7e03935a986572d53d18')->references(['tenant_id', 'id'])->on('academic_periods')->restrictOnDelete();
            $table->foreign(['tenant_id', 'grading_scale_id'], 'fk_08280fae34bd23df6b9f')->references(['tenant_id', 'id'])->on('grading_scales')->restrictOnDelete();
            $table->foreign(['tenant_id', 'created_by_id'], 'fk_58150cbed7b6e9984647')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->index(['tenant_id', 'status'], 'ix_1ca3e68c13c277e88d5b');
            $table->timestamps();
        });

        Schema::create('exam_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_f1682207ae575572cbe5');
            $table->foreignId('examination_id');
            $table->foreignId('subject_id')->nullable();
            $table->string('title');
            $table->unsignedInteger('position');
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->json('settings')->nullable();
            $table->foreign(['tenant_id', 'examination_id'], 'fk_c84be119949895efc074')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'subject_id'], 'fk_714ebe57b86b6d584adf')->references(['tenant_id', 'id'])->on('subjects')->restrictOnDelete();
            $table->unique(['tenant_id', 'examination_id', 'position'], 'uq_4066e6ec59773b104105');
            $table->timestamps();
        });

        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_52c15089d2d37a699d56');
            $table->foreignId('exam_section_id');
            $table->foreignId('question_version_id');
            $table->unsignedInteger('position');
            $table->decimal('marks', 12, 4);
            $table->foreign(['tenant_id', 'exam_section_id'], 'fk_8b4f865398a8f6628185')->references(['tenant_id', 'id'])->on('exam_sections')->restrictOnDelete();
            $table->foreign(['tenant_id', 'question_version_id'], 'fk_0d7d729d1e28982de5dc')->references(['tenant_id', 'id'])->on('question_versions')->restrictOnDelete();
            $table->unique(['tenant_id', 'exam_section_id', 'position'], 'uq_763863078c8bc3f18f36');
            $table->unique(['tenant_id', 'exam_section_id', 'question_version_id'], 'uq_d3f06a19ab102df578a9');
            $table->timestamps();
        });

        Schema::create('exam_question_pools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9d928c3feeddfef87c02');
            $table->foreignId('exam_section_id');
            $table->foreignId('question_bank_id');
            $table->foreignId('topic_id')->nullable();
            $table->string('difficulty')->nullable();
            $table->unsignedInteger('question_count');
            $table->decimal('marks', 12, 4);
            $table->foreign(['tenant_id', 'exam_section_id'], 'fk_e1bfa3a8608cccad3249')->references(['tenant_id', 'id'])->on('exam_sections')->restrictOnDelete();
            $table->foreign(['tenant_id', 'question_bank_id'], 'fk_3b76f968fa67ee169456')->references(['tenant_id', 'id'])->on('question_banks')->restrictOnDelete();
            $table->foreign(['tenant_id', 'topic_id'], 'fk_4b2649fe605491438a82')->references(['tenant_id', 'id'])->on('topics')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_centres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_78b5d2638dbc6b166cd6');
            $table->string('name');
            $table->string('code');
            $table->text('address')->nullable();
            $table->string('status')->default('active');
            $table->unique(['tenant_id', 'code'], 'uq_87ec86c1b6146ca54486');
            $table->timestamps();
        });

        Schema::create('exam_halls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1e61a298fb3881793282');
            $table->foreignId('exam_centre_id');
            $table->string('name');
            $table->unsignedInteger('capacity');
            $table->foreign(['tenant_id', 'exam_centre_id'], 'fk_93a0e128510e92a50612')->references(['tenant_id', 'id'])->on('exam_centres')->restrictOnDelete();
            $table->unique(['tenant_id', 'exam_centre_id', 'name'], 'uq_f4e514edeb679b842faf');
            $table->timestamps();
        });

        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3556c1c6eabc44983c4c');
            $table->foreignId('examination_id');
            $table->dateTime('opens_at');
            $table->dateTime('closes_at');
            $table->string('status')->default('scheduled');
            $table->foreign(['tenant_id', 'examination_id'], 'fk_6598455d43702b939aad')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->index(['tenant_id', 'opens_at', 'closes_at'], 'ix_4fab178044a215f58038');
            $table->timestamps();
        });

        Schema::create('exam_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_318dcdeadbe01ed93983');
            $table->foreignId('exam_schedule_id');
            $table->foreignId('exam_hall_id')->nullable();
            $table->string('name');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedInteger('capacity')->nullable();
            $table->foreign(['tenant_id', 'exam_schedule_id'], 'fk_7598d97e515d2c03b7d9')->references(['tenant_id', 'id'])->on('exam_schedules')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_hall_id'], 'fk_78cf6e228786925b9380')->references(['tenant_id', 'id'])->on('exam_halls')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3d0170bf1fa2e5c858a8');
            $table->foreignId('examination_id');
            $table->foreignId('candidate_profile_id')->nullable();
            $table->foreignId('candidate_group_id')->nullable();
            $table->foreignId('exam_schedule_id')->nullable();
            $table->foreignId('exam_batch_id')->nullable();
            $table->unsignedInteger('extra_seconds')->default(0);
            $table->foreign(['tenant_id', 'examination_id'], 'fk_8fc3e9d5ff29f73e69a1')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'candidate_profile_id'], 'fk_fdd77efafb54ffd8b736')->references(['tenant_id', 'id'])->on('candidate_profiles')->restrictOnDelete();
            $table->foreign(['tenant_id', 'candidate_group_id'], 'fk_07e5e9026f61e3241238')->references(['tenant_id', 'id'])->on('candidate_groups')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_schedule_id'], 'fk_ed36a19ec66906f61547')->references(['tenant_id', 'id'])->on('exam_schedules')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_batch_id'], 'fk_cba65573d48f05a9adbf')->references(['tenant_id', 'id'])->on('exam_batches')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_access_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_2778b4a39684863e9e30');
            $table->foreignId('exam_assignment_id');
            $table->string('code_hash');
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('used_at')->nullable();
            $table->foreign(['tenant_id', 'exam_assignment_id'], 'fk_687677e8f25682c8e075')->references(['tenant_id', 'id'])->on('exam_assignments')->restrictOnDelete();
            $table->unique(['tenant_id', 'code_hash'], 'uq_86f112922a457ec9f295');
            $table->timestamps();
        });

        Schema::create('invigilator_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_6d38088ee08c207406bf');
            $table->foreignId('exam_schedule_id');
            $table->foreignId('membership_id');
            $table->foreignId('exam_hall_id')->nullable();
            $table->foreign(['tenant_id', 'exam_schedule_id'], 'fk_470534e0b0fcbdefaac6')->references(['tenant_id', 'id'])->on('exam_schedules')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_e0eda58296003d19c224')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_hall_id'], 'fk_2c7216c2addef4c2d0a5')->references(['tenant_id', 'id'])->on('exam_halls')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1af6a5c235ebfccb6e93');
            $table->foreignId('examination_id');
            $table->foreignId('membership_id');
            $table->foreignId('exam_schedule_id')->nullable();
            $table->foreignId('exam_assignment_id')->nullable();
            $table->unsignedInteger('attempt_number');
            $table->string('status')->default('in_progress');
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('last_seen_at')->nullable();
            $table->json('settings_snapshot');
            $table->decimal('total_marks', 12, 4);
            $table->foreign(['tenant_id', 'examination_id'], 'fk_c133d61b6596469e57c3')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_9eb4eb112c8a4066c7e9')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_schedule_id'], 'fk_4bd5ab47ccb6507d50e2')->references(['tenant_id', 'id'])->on('exam_schedules')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_assignment_id'], 'fk_d1c6973caabd09a71c20')->references(['tenant_id', 'id'])->on('exam_assignments')->restrictOnDelete();
            $table->unique(['tenant_id', 'examination_id', 'membership_id', 'attempt_number'], 'uq_ae39f76086223eaa98d9');
            $table->index(['tenant_id', 'status', 'expires_at'], 'ix_6b7d32aaa4055cf416c6');
            $table->timestamps();
        });

        Schema::create('attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_91ed5118c01d76e39904');
            $table->foreignId('exam_attempt_id');
            $table->foreignId('question_version_id');
            $table->foreignId('exam_section_id');
            $table->unsignedInteger('position');
            $table->json('question_snapshot');
            $table->json('grading_snapshot');
            $table->decimal('marks', 12, 4);
            $table->foreign(['tenant_id', 'exam_attempt_id'], 'fk_f53ab83753d342dc3118')->references(['tenant_id', 'id'])->on('exam_attempts')->restrictOnDelete();
            $table->foreign(['tenant_id', 'question_version_id'], 'fk_c657862983d8c9769a51')->references(['tenant_id', 'id'])->on('question_versions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'exam_section_id'], 'fk_f78085d18039db43319b')->references(['tenant_id', 'id'])->on('exam_sections')->restrictOnDelete();
            $table->unique(['tenant_id', 'exam_attempt_id', 'position'], 'uq_cd9aa9ea9afa31f6bd33');
            $table->timestamps();
        });

        Schema::create('attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3252f708e7eeca35ff1f');
            $table->foreignId('attempt_question_id');
            $table->json('response')->nullable();
            $table->unsignedInteger('revision')->default(0);
            $table->dateTime('saved_at')->nullable();
            $table->decimal('score', 12, 4)->nullable();
            $table->foreignId('graded_by_id')->nullable();
            $table->dateTime('graded_at')->nullable();
            $table->text('feedback')->nullable();
            $table->foreign(['tenant_id', 'attempt_question_id'], 'fk_61f22437c6f92b28ccf6')->references(['tenant_id', 'id'])->on('attempt_questions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'graded_by_id'], 'fk_0af0d4db4744b3659983')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'attempt_question_id'], 'uq_61f22437c6f92b28ccf6');
            $table->timestamps();
        });

        Schema::create('attempt_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_fe6780a16cfc961bc6f4');
            $table->foreignId('exam_attempt_id');
            $table->string('event_type');
            $table->dateTime('occurred_at');
            $table->json('metadata')->nullable();
            $table->foreign(['tenant_id', 'exam_attempt_id'], 'fk_c3b234f9a042117ca63b')->references(['tenant_id', 'id'])->on('exam_attempts')->restrictOnDelete();
            $table->index(['tenant_id', 'exam_attempt_id', 'occurred_at'], 'ix_3e9c013baa59a321c235');
            $table->timestamps();
        });

        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_791aad11fec838838566');
            $table->foreignId('exam_attempt_id');
            $table->decimal('score', 12, 4);
            $table->decimal('max_score', 12, 4);
            $table->decimal('percentage', 12, 4);
            $table->string('grade')->nullable();
            $table->boolean('passed')->default(false);
            $table->string('status')->default('pending');
            $table->dateTime('published_at')->nullable();
            $table->foreign(['tenant_id', 'exam_attempt_id'], 'fk_7ca7afe5752e4fb2362b')->references(['tenant_id', 'id'])->on('exam_attempts')->restrictOnDelete();
            $table->unique(['tenant_id', 'exam_attempt_id'], 'uq_7ca7afe5752e4fb2362b');
            $table->timestamps();
        });

        Schema::create('exam_result_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_5acbcec40af4b352c3ba');
            $table->foreignId('exam_result_id');
            $table->foreignId('adjusted_by_id');
            $table->decimal('previous_score', 12, 4);
            $table->decimal('new_score', 12, 4);
            $table->text('reason');
            $table->foreign(['tenant_id', 'exam_result_id'], 'fk_d2024808a097b9681267')->references(['tenant_id', 'id'])->on('exam_results')->restrictOnDelete();
            $table->foreign(['tenant_id', 'adjusted_by_id'], 'fk_b5ba4c7caeb4d0496981')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('exam_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_25784b524145f7e718b3');
            $table->foreignId('exam_attempt_id');
            $table->foreignId('reported_by_id')->nullable();
            $table->string('type');
            $table->text('description');
            $table->string('status')->default('open');
            $table->dateTime('resolved_at')->nullable();
            $table->foreign(['tenant_id', 'exam_attempt_id'], 'fk_61fe2f3ce309e1596541')->references(['tenant_id', 'id'])->on('exam_attempts')->restrictOnDelete();
            $table->foreign(['tenant_id', 'reported_by_id'], 'fk_21d4c4e805cae119ae6d')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('exam_incidents');
        Schema::dropIfExists('exam_result_adjustments');
        Schema::dropIfExists('exam_results');
        Schema::dropIfExists('attempt_events');
        Schema::dropIfExists('attempt_answers');
        Schema::dropIfExists('attempt_questions');
        Schema::dropIfExists('exam_attempts');
        Schema::dropIfExists('invigilator_assignments');
        Schema::dropIfExists('exam_access_codes');
        Schema::dropIfExists('exam_assignments');
        Schema::dropIfExists('exam_batches');
        Schema::dropIfExists('exam_schedules');
        Schema::dropIfExists('exam_halls');
        Schema::dropIfExists('exam_centres');
        Schema::dropIfExists('exam_question_pools');
        Schema::dropIfExists('exam_questions');
        Schema::dropIfExists('exam_sections');
        Schema::dropIfExists('examinations');
        Schema::dropIfExists('grading_scales');
        Schema::dropIfExists('question_attachments');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('question_versions');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('question_banks');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('academic_periods');
        Schema::dropIfExists('academic_sessions');
        Schema::dropIfExists('candidate_group_members');
        Schema::dropIfExists('candidate_groups');
        Schema::dropIfExists('candidate_profiles');
    }
};
