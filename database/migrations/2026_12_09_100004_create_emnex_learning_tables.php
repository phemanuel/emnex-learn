<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1ec931025efdf94e3e55');
            $table->foreignId('membership_id');
            $table->string('student_number');
            $table->json('extra')->nullable();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_9543eb2b2da7c65618eb')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'membership_id'], 'uq_9543eb2b2da7c65618eb');
            $table->unique(['tenant_id', 'student_number'], 'uq_806b6a8f55fa4f883c0c');
            $table->timestamps();
        });

        Schema::create('instructor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_bb804d57282f8619b1fd');
            $table->foreignId('membership_id');
            $table->text('bio')->nullable();
            $table->foreignId('photo_id')->nullable();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_69b55dff1cef26772f19')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'photo_id'], 'fk_1f5d60e7d0eeb56d988f')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'membership_id'], 'uq_69b55dff1cef26772f19');
            $table->timestamps();
        });

        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_2af3e999b8f1fbfd16d2');
            $table->foreignId('parent_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->foreign(['tenant_id', 'parent_id'], 'fk_d33f6022c314c00b2f3f')->references(['tenant_id', 'id'])->on('course_categories')->restrictOnDelete();
            $table->unique(['tenant_id', 'slug'], 'uq_678a7252ad9a4d087d38');
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_497dbb93c6670337aea9');
            $table->foreignId('course_category_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->longText('description')->nullable();
            $table->string('status')->default('draft');
            $table->foreignId('thumbnail_id')->nullable();
            $table->unsignedInteger('access_days')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->json('settings')->nullable();
            $table->foreign(['tenant_id', 'course_category_id'], 'fk_7c5e4a4d3fded28b0d8a')->references(['tenant_id', 'id'])->on('course_categories')->restrictOnDelete();
            $table->foreign(['tenant_id', 'thumbnail_id'], 'fk_a7485f0ada3dc795d208')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'slug'], 'uq_47c205ab85840eba1a3b');
            $table->index(['tenant_id', 'status'], 'ix_7bd8a011d0ab060fe12f');
            $table->timestamps();
        });

        Schema::create('course_instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_4a5f02e441ff8be5b81d');
            $table->foreignId('course_id');
            $table->foreignId('instructor_profile_id');
            $table->foreign(['tenant_id', 'course_id'], 'fk_6ed54309fecb186816e5')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'instructor_profile_id'], 'fk_8c16260ab122ae685f35')->references(['tenant_id', 'id'])->on('instructor_profiles')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_id', 'instructor_profile_id'], 'uq_7024665e2430a59e49cb');
            $table->timestamps();
        });

        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_b7c7f342e2a387939db7');
            $table->foreignId('course_id');
            $table->string('title');
            $table->unsignedInteger('position');
            $table->foreign(['tenant_id', 'course_id'], 'fk_22ec0a0a1bc5ba63f8b5')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_id', 'position'], 'uq_48790aed45aeb57e4cb3');
            $table->timestamps();
        });

        Schema::create('video_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_176ce25d32fedf33c779');
            $table->string('provider');
            $table->string('external_id');
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('status')->default('pending');
            $table->json('metadata')->nullable();
            $table->unique(['tenant_id', 'provider', 'external_id'], 'uq_5b8f8fc1af36647c51a3');
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_357342935e30bdceec79');
            $table->foreignId('course_section_id');
            $table->foreignId('video_asset_id')->nullable();
            $table->string('title');
            $table->string('type');
            $table->longText('body')->nullable();
            $table->unsignedInteger('position');
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->boolean('is_preview')->default(false);
            $table->unsignedInteger('drip_days')->default(0);
            $table->string('status')->default('draft');
            $table->foreign(['tenant_id', 'course_section_id'], 'fk_4b1c463606c84810ed59')->references(['tenant_id', 'id'])->on('course_sections')->restrictOnDelete();
            $table->foreign(['tenant_id', 'video_asset_id'], 'fk_f8467fd574b7830f2397')->references(['tenant_id', 'id'])->on('video_assets')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_section_id', 'position'], 'uq_3fa39c2e1784759e4a3c');
            $table->timestamps();
        });

        Schema::create('lesson_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_a9b515b4a4c36e3c042b');
            $table->foreignId('lesson_id');
            $table->foreignId('media_file_id');
            $table->string('title');
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_92e40e141fde2c52644e')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_8f9dd5dd7999c81f2bfc')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('course_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_4b3617d99606347a8bc9');
            $table->foreignId('course_id');
            $table->foreignId('required_course_id');
            $table->foreign(['tenant_id', 'course_id'], 'fk_15306b6ceea0c231bc3a')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'required_course_id'], 'fk_22213137b6127c97414d')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_id', 'required_course_id'], 'uq_d017a8ee65eb5ce2846b');
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c7bfadf7aeb191f1855e');
            $table->foreignId('course_id');
            $table->foreignId('membership_id');
            $table->string('status')->default('active');
            $table->dateTime('enrolled_at');
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->foreign(['tenant_id', 'course_id'], 'fk_1466164336ddf25420a3')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_af1bf775d807a08a7666')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_id', 'membership_id'], 'uq_63dd98d93395c77bd8c3');
            $table->timestamps();
        });

        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_e4d6fd7f9616c678d0e4');
            $table->foreignId('enrollment_id');
            $table->foreignId('lesson_id');
            $table->unsignedInteger('position_seconds')->default(0);
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('last_viewed_at')->nullable();
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_985bba4e82453067a362')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_4048dc85a8065766a3dd')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->unique(['tenant_id', 'enrollment_id', 'lesson_id'], 'uq_713e9be4d98129f18e89');
            $table->timestamps();
        });

        Schema::create('lesson_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_d0a988e3bf446c0b0fa5');
            $table->foreignId('enrollment_id');
            $table->foreignId('lesson_id');
            $table->text('body');
            $table->unsignedInteger('position_seconds')->nullable();
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_c57c02daf0e0a9edcac0')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_4ccf23f833ff663ad010')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('lesson_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_6c512772be3e413f6c1a');
            $table->foreignId('enrollment_id');
            $table->foreignId('lesson_id');
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_0d5448a0b45246f18f43')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_1b761e790f706d82143b')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->unique(['tenant_id', 'enrollment_id', 'lesson_id'], 'uq_2a66fccdb0a915fbfaa7');
            $table->timestamps();
        });

        Schema::create('course_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_24350611c2a131bf6b25');
            $table->foreignId('course_id');
            $table->foreignId('lesson_id')->nullable();
            $table->foreignId('examination_id');
            $table->boolean('is_required')->default(true);
            $table->foreign(['tenant_id', 'course_id'], 'fk_1ee6bbab403b65390498')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_fb46b684670358570ef3')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->foreign(['tenant_id', 'examination_id'], 'fk_6c96cbe6aec5360151df')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c71f8462f965ac0abd15');
            $table->foreignId('course_id');
            $table->foreignId('lesson_id')->nullable();
            $table->string('title');
            $table->longText('instructions');
            $table->decimal('max_score', 12, 4);
            $table->dateTime('due_at')->nullable();
            $table->string('status')->default('draft');
            $table->foreign(['tenant_id', 'course_id'], 'fk_8601222eb9d51e5183b1')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'lesson_id'], 'fk_a9904b88c9a5eb5317be')->references(['tenant_id', 'id'])->on('lessons')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_d42c36739e7249a07665');
            $table->foreignId('assignment_id');
            $table->foreignId('enrollment_id');
            $table->longText('body')->nullable();
            $table->foreignId('media_file_id')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->string('status')->default('draft');
            $table->decimal('score', 12, 4)->nullable();
            $table->foreign(['tenant_id', 'assignment_id'], 'fk_d658283ef2072e821f5a')->references(['tenant_id', 'id'])->on('assignments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_021d9105ee5a1337075e')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_b19f2c71f07c989bede0')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'assignment_id', 'enrollment_id'], 'uq_6b0b708c9edd43ef0363');
            $table->timestamps();
        });

        Schema::create('assignment_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_4ce82ee088c7bda81341');
            $table->foreignId('assignment_submission_id');
            $table->foreignId('membership_id');
            $table->text('body');
            $table->foreign(['tenant_id', 'assignment_submission_id'], 'fk_5116878ea8b49207cf34')->references(['tenant_id', 'id'])->on('assignment_submissions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_33e78f4a5b9300feec17')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('course_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1ac849a4111e8572e360');
            $table->foreignId('course_id');
            $table->foreignId('membership_id');
            $table->unsignedInteger('rating');
            $table->text('body')->nullable();
            $table->string('status')->default('pending');
            $table->foreign(['tenant_id', 'course_id'], 'fk_66ae01ed4ac1e35dd82d')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_e3f32a46410786c8e817')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'course_id', 'membership_id'], 'uq_0e3e31d073375e0cf245');
            $table->timestamps();
        });

        Schema::create('course_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_2109f7969a149e6732ac');
            $table->foreignId('course_id');
            $table->foreignId('author_id');
            $table->string('title');
            $table->longText('body');
            $table->dateTime('published_at')->nullable();
            $table->foreign(['tenant_id', 'course_id'], 'fk_b00b1dd9b23aef3ce1cf')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'author_id'], 'fk_f760e1370cd2b9077a1a')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('course_announcements');
        Schema::dropIfExists('course_reviews');
        Schema::dropIfExists('assignment_feedback');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('course_assessments');
        Schema::dropIfExists('lesson_bookmarks');
        Schema::dropIfExists('lesson_notes');
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('course_prerequisites');
        Schema::dropIfExists('lesson_resources');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('video_assets');
        Schema::dropIfExists('course_sections');
        Schema::dropIfExists('course_instructors');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('course_categories');
        Schema::dropIfExists('instructor_profiles');
        Schema::dropIfExists('student_profiles');
    }
};
