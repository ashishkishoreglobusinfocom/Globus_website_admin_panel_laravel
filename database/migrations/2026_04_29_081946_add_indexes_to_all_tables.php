<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users
        Schema::table('users', function (Blueprint $table) {
            $table->index('email');
        });

        // Categories
        Schema::table('categories', function (Blueprint $table) {
            $table->index('parent_id');
            $table->index('slug');
            $table->index('deleted_at');
        });

        // Pages
        Schema::table('pages', function (Blueprint $table) {
            $table->index('category_id');
            $table->index('slug');
            $table->index('status');
            $table->index('created_by');
            $table->index('deleted_at');
        });

        // Products
        Schema::table('products', function (Blueprint $table) {
            $table->index('category_id');
            $table->index('sub_category_id');
            $table->index('status');
            $table->index('rating');
            $table->index('created_by');
            $table->index('deleted_at');
        });

        // Catalogs
        Schema::table('catalogs', function (Blueprint $table) {
            $table->index('category_id');
            $table->index('status');
            $table->index('created_by');
            $table->index('deleted_at');
        });

        // Notifications
        Schema::table('notifications', function (Blueprint $table) {
            $table->index('type');
            $table->index('status');
            $table->index('created_by');
            $table->index('deleted_at');
        });

        // Contacts
        Schema::table('contacts', function (Blueprint $table) {
            $table->index('email');
            $table->index('created_at');
        });

        // Settings
        Schema::table('settings', function (Blueprint $table) {
            $table->index('key');
        });

        // Roles & Permissions (Spatie)
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->index('model_id');
        });

        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->index('model_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['email']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['parent_id']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['deleted_at']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['deleted_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropIndex(['sub_category_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['deleted_at']);
        });

        Schema::table('catalogs', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['deleted_at']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['deleted_at']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropIndex(['key']);
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->dropIndex(['model_id']);
        });

        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropIndex(['model_id']);
        });
    }
};