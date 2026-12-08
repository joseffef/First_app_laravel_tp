<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'titre')) {
                $table->string('titre');
            }
            if (!Schema::hasColumn('posts', 'slug')) {
                $table->string('slug')->unique();
            }
            if (!Schema::hasColumn('posts', 'contenu')) {
                $table->text('contenu');
            }
            if (!Schema::hasColumn('posts', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (!Schema::hasColumn('posts', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }
        });

        // Si user_id / category_id existent déjà en NOT NULL, on les rend nullables
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->unsignedBigInteger('category_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // volontairement vide
    }
};