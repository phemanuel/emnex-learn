<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->json('configuration');
            $table->boolean('is_active')->default(true);
            $table->unique(['code'], 'uq_d77e7e027926996e8c28');
            $table->timestamps();
        });

        Schema::create('storefront_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_9ea291375a2ff319a9d8');
            $table->foreignId('theme_id')->nullable();
            $table->json('configuration');
            $table->foreignId('logo_id')->nullable();
            $table->foreignId('favicon_id')->nullable();
            $table->foreign(['theme_id'], 'fk_828bf81d35176ce87c2d')->references(['id'])->on('themes')->restrictOnDelete();
            $table->foreign(['tenant_id', 'logo_id'], 'fk_c1b589dbf1fe7db5756e')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->foreign(['tenant_id', 'favicon_id'], 'fk_864ed6e2384e1621a2d0')->references(['tenant_id', 'id'])->on('media_files')->restrictOnDelete();
            $table->unique('tenant_id');
            $table->timestamps();
        });

        Schema::create('storefront_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_04c4155d252589ca03c3');
            $table->string('title');
            $table->string('slug');
            $table->string('status')->default('draft');
            $table->json('seo')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->unique(['tenant_id', 'slug'], 'uq_f7cb8b506849d90669c4');
            $table->timestamps();
        });

        Schema::create('storefront_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_3cedf95fa14d2257a6fc');
            $table->foreignId('storefront_page_id');
            $table->string('type');
            $table->json('content');
            $table->unsignedInteger('position');
            $table->foreign(['tenant_id', 'storefront_page_id'], 'fk_7d13fadefac291504023')->references(['tenant_id', 'id'])->on('storefront_pages')->restrictOnDelete();
            $table->unique(['tenant_id', 'storefront_page_id', 'position'], 'uq_99403e4032135081aa05');
            $table->timestamps();
        });

        Schema::create('storefront_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_94c88c3bab8e15e70a51');
            $table->foreignId('parent_id')->nullable();
            $table->string('label');
            $table->string('url');
            $table->unsignedInteger('position')->default(0);
            $table->foreign(['tenant_id', 'parent_id'], 'fk_994d3e7f0f3738a301ae')->references(['tenant_id', 'id'])->on('storefront_menus')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_dbd9a86da10ebcc8d0df');
            $table->string('name');
            $table->text('body');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unique(['tenant_id', 'id'], 'uq_1cde4f8dc5473943ff11');
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('storefront_menus');
        Schema::dropIfExists('storefront_sections');
        Schema::dropIfExists('storefront_pages');
        Schema::dropIfExists('storefront_settings');
        Schema::dropIfExists('themes');
    }
};
