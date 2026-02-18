<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cms_services')) {
            Schema::create('cms_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->text('description');
            $table->string('icon')->default('code');
            $table->json('offerings')->nullable();
            $table->json('benefits')->nullable();
            $table->json('case_studies')->nullable();
            $table->json('meta_data')->nullable(); // SEO metadata
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_products')) {
            Schema::create('cms_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->text('description');
            $table->string('category');
            $table->string('icon')->default('briefcase');
            $table->string('hero_image')->nullable();
            $table->json('features')->nullable();
            $table->json('services')->nullable();
            $table->json('pricing')->nullable();
            $table->json('segments')->nullable();
            $table->json('competitors')->nullable();
            $table->json('case_studies')->nullable();
            $table->json('meta_data')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_industries')) {
            Schema::create('cms_industries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->text('description');
            $table->string('icon')->default('building');
            $table->json('challenges')->nullable();
            $table->json('solutions')->nullable();
            $table->json('applicable_products')->nullable();
            $table->json('applicable_services')->nullable();
            $table->json('case_studies')->nullable();
            $table->json('meta_data')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('case_studies')) {
            Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client_name');
            $table->string('industry');
            $table->string('featured_image')->nullable();
            $table->text('challenge');
            $table->text('solution');
            $table->text('results');
            $table->json('metrics')->nullable(); // [{"label": "ROI Increase", "value": "45%"}]
            $table->json('technologies')->nullable();
            $table->json('services_used')->nullable();
            $table->json('products_used')->nullable();
            $table->json('meta_data')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('site_settings_cms')) {
            Schema::create('site_settings_cms', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('type')->default('text'); // text, textarea, json, image, boolean
                $table->string('group')->default('general'); // general, hero, stats, contact, social
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hero_sections')) {
            Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page'); // home, about, services, products, etc.
            $table->string('heading');
            $table->text('subheading')->nullable();
            $table->text('description')->nullable();
            $table->string('primary_cta_text')->nullable();
            $table->string('primary_cta_link')->nullable();
            $table->string('secondary_cta_text')->nullable();
            $table->string('secondary_cta_link')->nullable();
            $table->string('background_image')->nullable();
            $table->string('background_video')->nullable();
            $table->json('stats')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content')->nullable();
            $table->json('sections')->nullable(); // Flexible page builder sections
            $table->string('template')->default('default');
            $table->json('meta_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (!Schema::hasTable('media')) {
            Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('original_filename');
            $table->string('mime_type');
            $table->integer('file_size');
            $table->string('path');
            $table->string('disk')->default('public');
            $table->string('collection')->nullable(); // products, services, case_studies, etc.
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->json('metadata')->nullable();
            $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('hero_sections');
        Schema::dropIfExists('site_settings_cms');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('cms_industries');
        Schema::dropIfExists('cms_products');
        Schema::dropIfExists('cms_services');
    }
};
