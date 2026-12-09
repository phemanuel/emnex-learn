<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unique(['code'], 'uq_16e999c481115ba9478f');
            $table->timestamps();
        });

        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id');
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_required')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('icon')->nullable();
            $table->string('unit')->nullable();
            $table->foreign(['module_id'], 'fk_4b20931dfb7b9e901e6f')->references(['id'])->on('modules')->restrictOnDelete();
            $table->unique(['code'], 'uq_4ec39bda21f9b3d46788');
            $table->timestamps();
        });

        Schema::create('feature_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feature_id');
            $table->char('currency', 3);
            $table->string('billing_cycle');
            $table->unsignedBigInteger('recurring_minor');
            $table->unsignedBigInteger('setup_minor')->default(0);
            $table->dateTime('effective_at');
            $table->dateTime('retired_at')->nullable();
            $table->foreign(['feature_id'], 'fk_67fd0672ee22067a4e57')->references(['id'])->on('features')->restrictOnDelete();
            $table->unique(['feature_id', 'currency', 'billing_cycle', 'effective_at'], 'uq_f37c4e769fbfab48ef23');
            $table->timestamps();
        });

        Schema::create('feature_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feature_id');
            $table->foreignId('required_feature_id');
            $table->foreign(['feature_id'], 'fk_189e138743f31010bc36')->references(['id'])->on('features')->restrictOnDelete();
            $table->foreign(['required_feature_id'], 'fk_1a3155ab4b0ec2951d35')->references(['id'])->on('features')->restrictOnDelete();
            $table->unique(['feature_id', 'required_feature_id'], 'uq_28840c28739765bb746b');
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_fc4c245ba8582914c661');
            $table->string('status')->default('draft');
            $table->char('currency', 3);
            $table->string('billing_cycle');
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('current_period_start')->nullable();
            $table->dateTime('current_period_end')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('grace_ends_at')->nullable();
            $table->index(['tenant_id', 'status', 'current_period_end'], 'ix_44b08d455270b91de2da');
            $table->timestamps();
        });

        Schema::create('subscription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_a32ff28573c9ee0366cd');
            $table->foreignId('subscription_id');
            $table->foreignId('feature_id');
            $table->foreignId('feature_price_id')->nullable();
            $table->string('feature_name');
            $table->unsignedBigInteger('recurring_minor');
            $table->unsignedBigInteger('setup_minor')->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->json('limits')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->foreign(['tenant_id', 'subscription_id'], 'fk_a76a1dd0a95129e52cce')->references(['tenant_id', 'id'])->on('subscriptions')->restrictOnDelete();
            $table->foreign(['feature_id'], 'fk_84418cfc8fa58be67ffc')->references(['id'])->on('features')->restrictOnDelete();
            $table->foreign(['feature_price_id'], 'fk_8d60291d738ff2b3a804')->references(['id'])->on('feature_prices')->restrictOnDelete();
            $table->unique(['tenant_id', 'subscription_id', 'feature_id'], 'uq_062d0e9d520254e9de36');
            $table->timestamps();
        });

        Schema::create('tenant_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_4d67320482cd5c016d20');
            $table->foreignId('feature_id');
            $table->foreignId('subscription_item_id')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->dateTime('enabled_at')->nullable();
            $table->dateTime('disabled_at')->nullable();
            $table->json('configuration')->nullable();
            $table->foreign(['feature_id'], 'fk_d5b0cf2f336ae5ef1025')->references(['id'])->on('features')->restrictOnDelete();
            $table->foreign(['tenant_id', 'subscription_item_id'], 'fk_09ceea52a5dabd11cd95')->references(['tenant_id', 'id'])->on('subscription_items')->restrictOnDelete();
            $table->unique(['tenant_id', 'feature_id'], 'uq_c3450f96c3808c18f687');
            $table->timestamps();
        });

        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable();
            $table->foreignId('feature_id')->nullable();
            $table->foreignId('permission_id')->nullable();
            $table->string('area');
            $table->string('label');
            $table->string('route_name')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('code');
            $table->foreign(['parent_id'], 'fk_626351f6964a72742b15')->references(['id'])->on('navigation_items')->restrictOnDelete();
            $table->foreign(['feature_id'], 'fk_b94439963b27ff832b37')->references(['id'])->on('features')->restrictOnDelete();
            $table->foreign(['permission_id'], 'fk_65fe6f550216f74c0e01')->references(['id'])->on('permissions')->restrictOnDelete();
            $table->unique(['code'], 'uq_32dcfc63467089034b9a');
            $table->timestamps();
        });

        Schema::create('subscription_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_6963530892efec442712');
            $table->foreignId('subscription_id');
            $table->foreignId('requested_by_id')->nullable();
            $table->string('status')->default('pending');
            $table->json('changes');
            $table->dateTime('effective_at')->nullable();
            $table->foreign(['tenant_id', 'subscription_id'], 'fk_4c80124f3f84433acb4d')->references(['tenant_id', 'id'])->on('subscriptions')->restrictOnDelete();
            $table->foreign(['tenant_id', 'requested_by_id'], 'fk_803bf727030960dd9c92')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('type');
            $table->unsignedBigInteger('amount_minor')->nullable();
            $table->decimal('percentage', 12, 4)->nullable();
            $table->char('currency', 3)->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unique(['code'], 'uq_010e800ce763ae76fcf4');
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1d1f9f4ebc3b61cdc83c');
            $table->foreignId('subscription_id')->nullable();
            $table->string('number');
            $table->char('currency', 3);
            $table->string('status')->default('draft');
            $table->unsignedBigInteger('subtotal_minor');
            $table->unsignedBigInteger('discount_minor')->default(0);
            $table->unsignedBigInteger('tax_minor')->default(0);
            $table->unsignedBigInteger('total_minor');
            $table->dateTime('due_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreign(['tenant_id', 'subscription_id'], 'fk_478ca4163346871cbabb')->references(['tenant_id', 'id'])->on('subscriptions')->restrictOnDelete();
            $table->unique(['tenant_id', 'number'], 'uq_e890b754e5c7ccf21250');
            $table->index(['tenant_id', 'status', 'due_at'], 'ix_c1ee97f79a7b4dc4ed07');
            $table->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_4eb1d8aec1e135afdd45');
            $table->foreignId('invoice_id');
            $table->foreignId('subscription_item_id')->nullable();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('unit_minor');
            $table->unsignedBigInteger('total_minor');
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_b2c24880d15f14bb8042')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->foreign(['tenant_id', 'subscription_item_id'], 'fk_4167cdcb164c9c92cab2')->references(['tenant_id', 'id'])->on('subscription_items')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_96cd16c38933635e2e82');
            $table->string('provider');
            $table->string('provider_reference');
            $table->string('status')->default('active');
            $table->json('metadata')->nullable();
            $table->unique(['tenant_id', 'provider', 'provider_reference'], 'uq_1c5360f0d1601a938c8d');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_e935e0452ca964c770a6');
            $table->foreignId('invoice_id');
            $table->string('provider');
            $table->string('reference');
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('status')->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->foreign(['tenant_id', 'invoice_id'], 'fk_e7305f93cf66a39fcd2d')->references(['tenant_id', 'id'])->on('invoices')->restrictOnDelete();
            $table->unique(['tenant_id', 'provider', 'reference'], 'uq_263ca898dcb02c3c4cb3');
            $table->timestamps();
        });

        Schema::create('usage_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_6e986c3f30c79a6790ae');
            $table->foreignId('feature_id');
            $table->string('metric');
            $table->dateTime('period_start');
            $table->dateTime('period_end');
            $table->unsignedBigInteger('quantity')->default(0);
            $table->foreign(['feature_id'], 'fk_f7778cde8196096b54d0')->references(['id'])->on('features')->restrictOnDelete();
            $table->unique(['tenant_id', 'feature_id', 'metric', 'period_start'], 'uq_7508ecfba5e66e44cdef');
            $table->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->string('event_key');
            $table->json('payload');
            $table->string('status')->default('pending');
            $table->dateTime('processed_at')->nullable();
            $table->unique(['provider', 'event_key'], 'uq_413b6d94dee1b29853d1');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
        Schema::dropIfExists('usage_records');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('subscription_changes');
        Schema::dropIfExists('navigation_items');
        Schema::dropIfExists('tenant_features');
        Schema::dropIfExists('subscription_items');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('feature_dependencies');
        Schema::dropIfExists('feature_prices');
        Schema::dropIfExists('features');
        Schema::dropIfExists('modules');
    }
};
