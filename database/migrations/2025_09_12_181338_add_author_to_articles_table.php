<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // 著者名とイメージを追加する
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'author')) {
                $table->string('author')->nullable()->after('add');
            }
            if (! Schema::hasColumn('articles', 'image')) {
                $table->string('image')->nullable()->after('author');
            }

        });
    }


    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles', 'author')) {
                $table->dropColumn('author');
            }
            if (Schema::hasColumn('articles', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
