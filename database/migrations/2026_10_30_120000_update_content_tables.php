<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('type')->default('general');
                $table->timestamps();
            });
        } else {
            Schema::table('categories', function (Blueprint $table) {
                if (! Schema::hasColumn('categories', 'name')) {
                    $table->string('name');
                }
                if (! Schema::hasColumn('categories', 'slug')) {
                    $table->string('slug')->unique();
                }
                if (! Schema::hasColumn('categories', 'type')) {
                    $table->string('type')->default('general');
                }
            });
        }

        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('body')->nullable();
                $table->string('image')->nullable();
                $table->boolean('is_published')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('posts', function (Blueprint $table) {
                if (! Schema::hasColumn('posts', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();
                }
                if (! Schema::hasColumn('posts', 'title')) {
                    $table->string('title');
                }
                if (! Schema::hasColumn('posts', 'slug')) {
                    $table->string('slug')->unique();
                }
                if (! Schema::hasColumn('posts', 'excerpt')) {
                    $table->text('excerpt')->nullable();
                }
                if (! Schema::hasColumn('posts', 'body')) {
                    $table->longText('body')->nullable();
                }
                if (! Schema::hasColumn('posts', 'image')) {
                    $table->string('image')->nullable();
                }
                if (! Schema::hasColumn('posts', 'is_published')) {
                    $table->boolean('is_published')->default(false);
                }
                if (! Schema::hasColumn('posts', 'published_at')) {
                    $table->timestamp('published_at')->nullable();
                }
                if (! Schema::hasColumn('posts', 'sort_order')) {
                    $table->unsignedInteger('sort_order')->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['title', 'slug', 'excerpt', 'body', 'image', 'is_published', 'published_at', 'sort_order']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name', 'slug', 'type']);
        });
    }
};
