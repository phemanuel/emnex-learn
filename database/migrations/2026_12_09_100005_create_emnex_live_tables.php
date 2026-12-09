<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cohorts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_bf8bc3bbe23f07e5af18');
            $table->foreignId('course_id');
            $table->string('name');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('status')->default('draft');
            $table->foreign(['tenant_id', 'course_id'], 'fk_f8df03533a704b91f6f4')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('cohort_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9a972f0f3cb7fafa25cf');
            $table->foreignId('cohort_id');
            $table->foreignId('enrollment_id');
            $table->foreign(['tenant_id', 'cohort_id'], 'fk_1be44ee62ccacb6b8b3d')->references(['tenant_id', 'id'])->on('cohorts')->restrictOnDelete();
            $table->foreign(['tenant_id', 'enrollment_id'], 'fk_9506d1589a5f17f24e3e')->references(['tenant_id', 'id'])->on('enrollments')->restrictOnDelete();
            $table->unique(['tenant_id', 'cohort_id', 'enrollment_id'], 'uq_cc148b040c68a3a4dadb');
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_d76b92d6466ca9c15f4f');
            $table->foreignId('cohort_id');
            $table->string('title');
            $table->string('provider')->nullable();
            $table->text('join_url')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status')->default('scheduled');
            $table->foreign(['tenant_id', 'cohort_id'], 'fk_ffa3cb753dac01779693')->references(['tenant_id', 'id'])->on('cohorts')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('session_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_07a40f1514fde84a6886');
            $table->foreignId('live_session_id');
            $table->foreignId('membership_id');
            $table->dateTime('joined_at')->nullable();
            $table->dateTime('left_at')->nullable();
            $table->string('status')->default('absent');
            $table->foreign(['tenant_id', 'live_session_id'], 'fk_989181e349e323d16eed')->references(['tenant_id', 'id'])->on('live_sessions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_97fc18d958019a5fded3')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'live_session_id', 'membership_id'], 'uq_04cb1aecaa99f6e8e0c0');
            $table->timestamps();
        });

        Schema::create('session_recordings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_e7a6bf9e106f0610b96e');
            $table->foreignId('live_session_id');
            $table->foreignId('video_asset_id');
            $table->string('title');
            $table->foreign(['tenant_id', 'live_session_id'], 'fk_5a44f2f97fe05e275aaa')->references(['tenant_id', 'id'])->on('live_sessions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'video_asset_id'], 'fk_e6d13ec2652154b95d83')->references(['tenant_id', 'id'])->on('video_assets')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_8ac03a6127e3e851aa29');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        Schema::create('learning_path_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_6166e8f03874257fc5c0');
            $table->foreignId('learning_path_id');
            $table->foreignId('course_id');
            $table->unsignedInteger('position');
            $table->foreign(['tenant_id', 'learning_path_id'], 'fk_eb8b3b4843e68c7fe863')->references(['tenant_id', 'id'])->on('learning_paths')->restrictOnDelete();
            $table->foreign(['tenant_id', 'course_id'], 'fk_633291f58148e4ae252d')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->unique(['tenant_id', 'learning_path_id', 'position'], 'uq_98ac88181080e265474a');
            $table->unique(['tenant_id', 'learning_path_id', 'course_id'], 'uq_be9715b45638a23f209a');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('learning_path_courses');
        Schema::dropIfExists('learning_paths');
        Schema::dropIfExists('session_recordings');
        Schema::dropIfExists('session_attendance');
        Schema::dropIfExists('live_sessions');
        Schema::dropIfExists('cohort_members');
        Schema::dropIfExists('cohorts');
    }
};
