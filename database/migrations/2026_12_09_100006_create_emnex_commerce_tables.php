<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_21555fe6b9e2eabedb8d');
            $table->string('name');
            $table->string('slug');
            $table->unique(['tenant_id', 'slug'], 'uq_001e779a813a2848c90d');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3717fd3d1fefaaa6dfe5');
            $table->foreignId('product_category_id')->nullable();
            $table->foreignId('course_id')->nullable();
            $table->foreignId('examination_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('type');
            $table->unsignedBigInteger('price_minor');
            $table->char('currency', 3);
            $table->string('status')->default('draft');
            $table->longText('description')->nullable();
            $table->foreign(['tenant_id', 'product_category_id'], 'fk_fff0f6e765a89c66eca5')->references(['tenant_id', 'id'])->on('product_categories')->restrictOnDelete();
            $table->foreign(['tenant_id', 'course_id'], 'fk_754ee2dd212846c82aed')->references(['tenant_id', 'id'])->on('courses')->restrictOnDelete();
            $table->foreign(['tenant_id', 'examination_id'], 'fk_9f76db1ba7ccc25ed5e9')->references(['tenant_id', 'id'])->on('examinations')->restrictOnDelete();
            $table->unique(['tenant_id', 'slug'], 'uq_4b84c8a5fbd36657b12a');
            $table->timestamps();
        });

        Schema::create('product_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_8cb886cf1ff3c5aa982d');
            $table->foreignId('product_id');
            $table->foreignId('media_file_id');
            $table->foreign(['tenant_id', 'product_id'], 'fk_06334e2ef8ff2991daaf')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->foreign(['tenant_id', 'media_file_id'], 'fk_5ad9e72f562a17d89cd9')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique(['tenant_id', 'product_id', 'media_file_id'], 'uq_bbea10c56083e1dc33bf');
            $table->timestamps();
        });

        Schema::create('product_bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3b75ae6bbfd3d7811e1c');
            $table->foreignId('product_id');
            $table->foreign(['tenant_id', 'product_id'], 'fk_33465d20a9b0ff2ce1e3')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->unique(['tenant_id', 'product_id'], 'uq_33465d20a9b0ff2ce1e3');
            $table->timestamps();
        });

        Schema::create('bundle_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_94666ed791c1ffd14b42');
            $table->foreignId('product_bundle_id');
            $table->foreignId('product_id');
            $table->foreign(['tenant_id', 'product_bundle_id'], 'fk_adb286b4501d82b41c1e')->references(['tenant_id', 'id'])->on('product_bundles')->restrictOnDelete();
            $table->foreign(['tenant_id', 'product_id'], 'fk_f31bb00d132773207687')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->unique(['tenant_id', 'product_bundle_id', 'product_id'], 'uq_b1f628bb86f4c98f7a1f');
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_dba251e48a716d8bd41a');
            $table->foreignId('membership_id');
            $table->string('status')->default('open');
            $table->char('currency', 3);
            $table->foreign(['tenant_id', 'membership_id'], 'fk_b9a150d58720de9f3274')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_805123c9067b552633e0');
            $table->foreignId('cart_id');
            $table->foreignId('product_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->foreign(['tenant_id', 'cart_id'], 'fk_33476c151de987032d79')->references(['tenant_id', 'id'])->on('carts')->restrictOnDelete();
            $table->foreign(['tenant_id', 'product_id'], 'fk_19512970470ae3907fef')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->unique(['tenant_id', 'cart_id', 'product_id'], 'uq_9944a8f9b7735aa52de4');
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_aa85ab923f7d21c981b7');
            $table->string('code');
            $table->string('type');
            $table->unsignedBigInteger('amount_minor')->nullable();
            $table->decimal('percentage', 12, 4)->nullable();
            $table->char('currency', 3)->nullable();
            $table->unsignedInteger('max_uses')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unique(['tenant_id', 'code'], 'uq_660ebb7b6e1c03b79864');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_82fa5d8562d5e24ff14c');
            $table->foreignId('membership_id');
            $table->foreignId('coupon_id')->nullable();
            $table->string('number');
            $table->char('currency', 3);
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('subtotal_minor');
            $table->unsignedBigInteger('discount_minor')->default(0);
            $table->unsignedBigInteger('tax_minor')->default(0);
            $table->unsignedBigInteger('total_minor');
            $table->dateTime('paid_at')->nullable();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_e11f7857f4b7c7265ad6')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'coupon_id'], 'fk_d2a5c88615c54fa18874')->references(['tenant_id', 'id'])->on('coupons')->restrictOnDelete();
            $table->unique(['tenant_id', 'number'], 'uq_0216e66688ddbae92f6d');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c48cd3086f8f7bc5bb88');
            $table->foreignId('order_id');
            $table->foreignId('product_id')->nullable();
            $table->string('product_name');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_minor');
            $table->unsignedBigInteger('total_minor');
            $table->foreign(['tenant_id', 'order_id'], 'fk_41fcf6da6de5c2bad79a')->references(['tenant_id', 'id'])->on('orders')->restrictOnDelete();
            $table->foreign(['tenant_id', 'product_id'], 'fk_d47d5edc2c1bc8f87505')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_0539f50923aa5dcc90ba');
            $table->foreignId('order_id');
            $table->string('provider');
            $table->string('reference');
            $table->char('currency', 3);
            $table->unsignedBigInteger('amount_minor');
            $table->string('status')->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->foreign(['tenant_id', 'order_id'], 'fk_1cdf022ef8f8bf8d42b9')->references(['tenant_id', 'id'])->on('orders')->restrictOnDelete();
            $table->unique(['tenant_id', 'provider', 'reference'], 'uq_0f08c9d1bd03d25ef06a');
            $table->timestamps();
        });

        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_bc6a5c368de6d9621228');
            $table->foreignId('coupon_id');
            $table->foreignId('order_id');
            $table->foreignId('membership_id');
            $table->foreign(['tenant_id', 'coupon_id'], 'fk_0a717f3d44d2cd70dd07')->references(['tenant_id', 'id'])->on('coupons')->restrictOnDelete();
            $table->foreign(['tenant_id', 'order_id'], 'fk_714531fc861d51be6d7d')->references(['tenant_id', 'id'])->on('orders')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_dd64286c80df1cced764')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->unique(['tenant_id', 'coupon_id', 'order_id'], 'uq_eb51d88e68255e3af6b9');
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_5a1080197b2393fd46e7');
            $table->foreignId('order_payment_id');
            $table->unsignedBigInteger('amount_minor');
            $table->string('status')->default('pending');
            $table->string('provider_reference')->nullable();
            $table->text('reason')->nullable();
            $table->foreign(['tenant_id', 'order_payment_id'], 'fk_59f8cd072c96c8df4855')->references(['tenant_id', 'id'])->on('order_payments')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_ffb150f13ae30a24ec83');
            $table->foreignId('order_id');
            $table->unsignedBigInteger('amount_minor');
            $table->string('status')->default('pending');
            $table->foreign(['tenant_id', 'order_id'], 'fk_32abe538d733f255362a')->references(['tenant_id', 'id'])->on('orders')->restrictOnDelete();
            $table->unique(['tenant_id', 'order_id'], 'uq_32abe538d733f255362a');
            $table->timestamps();
        });

        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_98f572f37c82b3ae850e');
            $table->char('currency', 3);
            $table->unsignedBigInteger('amount_minor');
            $table->string('status')->default('pending');
            $table->string('provider_reference')->nullable();
            $table->dateTime('settled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c6616fd1964e16620525');
            $table->foreignId('order_id')->nullable();
            $table->foreignId('settlement_id')->nullable();
            $table->char('currency', 3);
            $table->unsignedBigInteger('amount_minor');
            $table->string('direction');
            $table->string('account');
            $table->string('reference');
            $table->foreign(['tenant_id', 'order_id'], 'fk_54adaec87715f9f5fce1')->references(['tenant_id', 'id'])->on('orders')->restrictOnDelete();
            $table->foreign(['tenant_id', 'settlement_id'], 'fk_0d4f9a80952f22025ec9')->references(['tenant_id', 'id'])->on('settlements')->restrictOnDelete();
            $table->unique(['tenant_id', 'reference'], 'uq_49f48ea60accb4744b7f');
            $table->timestamps();
        });

        Schema::create('product_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_c6cae445e638a0de5636');
            $table->foreignId('order_item_id');
            $table->foreignId('membership_id');
            $table->foreignId('product_id');
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('revoked_at')->nullable();
            $table->foreign(['tenant_id', 'order_item_id'], 'fk_2e1a6540142aea4aa9ae')->references(['tenant_id', 'id'])->on('order_items')->restrictOnDelete();
            $table->foreign(['tenant_id', 'membership_id'], 'fk_f550c5210fc3c07d8fb4')->references(['tenant_id', 'id'])->on('tenant_memberships')->restrictOnDelete();
            $table->foreign(['tenant_id', 'product_id'], 'fk_a11e67862763ef9791bf')->references(['tenant_id', 'id'])->on('products')->restrictOnDelete();
            $table->unique(['tenant_id', 'order_item_id', 'membership_id', 'product_id'], 'uq_854ab60ead94fba1183a');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('product_entitlements');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('settlements');
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('order_payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('bundle_items');
        Schema::dropIfExists('product_bundles');
        Schema::dropIfExists('product_files');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};
