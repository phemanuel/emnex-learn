<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ff742db2f62be8748326');
            $table->foreignId('author_id');
            $table->string('title');
            $table->longText('body');
            $table->json('audience')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->foreign(['tenant_id', 'author_id'], 'fk_1cc5305f147b4c0b3d8d')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('discussions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_859cd8621ba9ba6a6a23');
            $table->foreignId('course_id')->nullable();
            $table->foreignId('author_id');
            $table->string('title');
            $table->longText('body');
            $table->string('status')->default('open');
            $table->foreign(['tenant_id', 'course_id'], 'fk_e3dcc59268f0f8792147')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'author_id'], 'fk_08a8a372b8b490de3eea')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('discussion_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_0bb9278a4a724259b6f7');
            $table->foreignId('discussion_id');
            $table->foreignId('author_id');
            $table->foreignId('parent_id')->nullable();
            $table->longText('body');
            $table->foreign(['tenant_id', 'discussion_id'], 'fk_dc72c38b3a61a00468d7')->references(['tenant_id', 'id'])->on('discussions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'author_id'], 'fk_79f44fc39aa845f7ae05')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'parent_id'], 'fk_acadf073c87a3139a022')->references(['tenant_id', 'id'])->on('discussion_replies')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c69a73f31447bc763678');
            $table->string('title')->nullable();
            $table->string('type')->default('direct');
            $table->timestamps();
        });

        Schema::create('conversation_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ee69aaa71471296b4b4c');
            $table->foreignId('conversation_id');
            $table->foreignId('membership_id');
            $table->dateTime('last_read_at')->nullable();
            $table->foreign(['tenant_id', 'conversation_id'], 'fk_c263954f4cc5f3e1ded6')->references(['tenant_id', 'id'])->on('conversations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_f9a6e82581ca0c9a3c40')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'conversation_id', 'membership_id'], 'uq_583dd3b4746393083853');
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_eb2e5960bbb8e9f86fa9');
            $table->foreignId('conversation_id');
            $table->foreignId('sender_id');
            $table->longText('body');
            $table->foreignId('media_file_id')->nullable();
            $table->foreign(['tenant_id', 'conversation_id'], 'fk_53064aeab5d014c62edc')->references(['tenant_id', 'id'])->on('conversations')->restrictOnDelete();
            $table->foreign(['tenant_id', 'sender_id'], 'fk_5de15a0b65282ef5b0a5')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_0d60a60fb44925eb6b1f')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('tenant_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_d5781333dc3284c6cca6');
            $table->foreignId('membership_id');
            $table->string('type');
            $table->json('data');
            $table->dateTime('read_at')->nullable();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_2af6d6df046a685e2602')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->index(['tenant_id', 'membership_id', 'read_at'], 'ix_084b8b135c84e2914ab0');
            $table->timestamps();
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ab5c6c707010ad6fe985');
            $table->string('code');
            $table->string('subject');
            $table->longText('body');
            $table->unique(['tenant_id', 'code'], 'uq_1387521e7f93540dc40d');
            $table->timestamps();
        });

        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9b0345834b288728f1fe');
            $table->foreignId('membership_id');
            $table->string('channel');
            $table->string('event');
            $table->boolean('enabled')->default(true);
            $table->foreign(['tenant_id', 'membership_id'], 'fk_4a913778dd772888c319')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'membership_id', 'channel', 'event'], 'uq_ab50a0c7251392c88061');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('tenant_notifications');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversation_members');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('discussion_replies');
        Schema::dropIfExists('discussions');
        Schema::dropIfExists('announcements');
    }
};
