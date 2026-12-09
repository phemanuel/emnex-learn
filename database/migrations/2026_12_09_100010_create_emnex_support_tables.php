<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('support_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->unique(['code'], 'uq_bac2592f08291d4edb34');
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_a187a30e1b46e4a12a59');
            $table->foreignId('support_category_id');
            $table->foreignId('membership_id');
            $table->foreignId('assigned_user_id')->nullable();
            $table->string('subject');
            $table->string('status')->default('open');
            $table->string('priority')->default('normal');
            $table->foreign(['support_category_id'], 'fk_70ddc116b027d78c63bc')->references(['id'])->on('support_categories')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_40d4bdc7285f8770513e')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['assigned_user_id'], 'fk_e053ee21dd0f36822cff')->references(['id'])->on('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_36dc3e24404c041b5c81');
            $table->foreignId('support_ticket_id');
            $table->foreignId('membership_id')->nullable();
            $table->foreignId('platform_user_id')->nullable();
            $table->longText('body');
            $table->foreign(['tenant_id', 'support_ticket_id'], 'fk_41fca7ef1c8bdbb04c03')->references(['tenant_id', 'id'])->on('support_tickets')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_ca51ea22bea517f54b62')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['platform_user_id'], 'fk_84def3fb2128b70f8589')->references(['id'])->on('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_8930948e9c8c2ad379da');
            $table->foreignId('ticket_reply_id');
            $table->foreignId('media_file_id');
            $table->foreign(['tenant_id', 'ticket_reply_id'], 'fk_7da188842f4075063a13')->references(['tenant_id', 'id'])->on('ticket_replies')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_9f1331464c7b92cf1a85')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'ticket_reply_id', 'media_file_id'], 'uq_dc6a8fb79b73895a1f36');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('support_categories');
    }
};
