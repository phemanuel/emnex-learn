<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('status')->default('active');
            $table->string('timezone')->default('UTC');
            $table->char('currency', 3)->default('NGN');
            $table->json('settings')->nullable();
            $table->unique(['slug'], 'uq_c30834577265085b66a7');
            $table->timestamps();
        });

        Schema::create('tenant_domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ba111f2f8a5c59f5566d');
            $table->string('domain');
            $table->boolean('is_primary')->default(false);
            $table->dateTime('verified_at')->nullable();
            $table->unique(['tenant_id', 'domain'], 'uq_b65d7816bc6841c60e92');
            $table->timestamps();
        });

        Schema::create('tenant_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_2ba510b2487265aaaee1');
            $table->string('key');
            $table->json('value');
            $table->unique(['tenant_id', 'key'], 'uq_1e7f1aa1d3cd70c2c965');
            $table->timestamps();
        });

        Schema::create('tenant_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_f3a19fdb6da544089fce');
            $table->foreignId('user_id');
            $table->string('status')->default('active');
            $table->dateTime('joined_at')->nullable();
            $table->foreign(['user_id'], 'fk_2dce724aa98e3fa0a6be')->references(['id'])->on('users')->restrictOnDelete();
            $table->unique(['tenant_id', 'user_id'], 'uq_90b2f6cf72f4c780f433');
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_87dd13061d26a026947d');
            $table->string('name');
            $table->string('code');
            $table->text('description')->nullable();
            $table->unique(['tenant_id', 'code'], 'uq_14e282c67558af48b507');
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->unique(['code'], 'uq_4bbd588a96515ba0d6b2');
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_80d8ca402049aafd0099');
            $table->foreignId('role_id');
            $table->foreignId('permission_id');
            $table->foreign(['tenant_id', 'role_id'], 'fk_b46630dde3ab58cb8ed2')->references(['tenant_id', 'id'])->on('roles')->restrictOnDelete();
            $table->foreign(['permission_id'], 'fk_d1dbde1f9f8fb397021a')->references(['id'])->on('permissions')->restrictOnDelete();
            $table->unique(['tenant_id', 'role_id', 'permission_id'], 'uq_768e9ab4f2b4c7cd6246');
            $table->timestamps();
        });

        Schema::create('role_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_087f2b031730b72cd746');
            $table->foreignId('membership_id');
            $table->foreignId('role_id');
            $table->foreign(['tenant_id', 'membership_id'], 'fk_bd12fa4b2800374933f0')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'role_id'], 'fk_b6530032a7a2e4cfa02f')->references(['tenant_id', 'id'])->on('roles')->restrictOnDelete();
            $table->unique(['tenant_id', 'membership_id', 'role_id'], 'uq_13deb734bb4d42d3ee2c');
            $table->timestamps();
        });

        Schema::create('platform_roles', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->unique(['code'], 'uq_49388e21f375ef301c29');
            $table->timestamps();
        });

        Schema::create('platform_role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_role_id');
            $table->foreignId('permission_id');
            $table->foreign(['platform_role_id'], 'fk_9847101c090c8807cf8e')->references(['id'])->on('platform_roles')->restrictOnDelete();
            $table->foreign(['permission_id'], 'fk_8d22fce04db1ad16f088')->references(['id'])->on('permissions')->restrictOnDelete();
            $table->unique(['platform_role_id', 'permission_id'], 'uq_ba302deebabadcaa6bf7');
            $table->timestamps();
        });

        Schema::create('platform_role_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_role_id');
            $table->foreignId('user_id');
            $table->foreign(['platform_role_id'], 'fk_4c0c43ef54bd5f811ea2')->references(['id'])->on('platform_roles')->restrictOnDelete();
            $table->foreign(['user_id'], 'fk_c74010eab02cfbf602af')->references(['id'])->on('users')->restrictOnDelete();
            $table->unique(['platform_role_id', 'user_id'], 'uq_fc0bcced0287552af531');
            $table->timestamps();
        });

        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->json('value');
            $table->unique(['key'], 'uq_e81da82c6e22189ac9f5');
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_265ed6a4a69693023c44');
            $table->foreignId('actor_membership_id')->nullable();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address')->nullable();
            $table->foreign(['tenant_id', 'actor_membership_id'], 'fk_e034d0446d4d27a2ae62')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('platform_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_user_id')->nullable();
            $table->string('action');
            $table->json('metadata')->nullable();
            $table->foreign(['actor_user_id'], 'fk_c5d0036994153b2716a7')->references(['id'])->on('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_738139a07e19e8c699d8');
            $table->foreignId('uploaded_by_id')->nullable();
            $table->string('disk');
            $table->string('path');
            $table->string('mime_type');
            $table->unsignedBigInteger('size_bytes');
            $table->string('original_name');
            $table->string('status')->default('pending');
            $table->string('checksum')->nullable();
            $table->foreign(['tenant_id', 'uploaded_by_id'], 'fk_bd7f61aff42edd2140f9')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'disk', 'path'], 'uq_24dc80942a8ba781fa76');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('platform_activity_logs');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('platform_role_assignments');
        Schema::dropIfExists('platform_role_permissions');
        Schema::dropIfExists('platform_roles');
        Schema::dropIfExists('role_assignments');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('tenant_memberships');
        Schema::dropIfExists('tenant_settings');
        Schema::dropIfExists('tenant_domains');
        Schema::dropIfExists('tenants');
    }
};
