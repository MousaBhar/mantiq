<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->string('title_ar')->nullable()->after('title');
            $table->text('description_ar')->nullable()->after('description');
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->string('title_ar')->nullable()->after('title');
            $table->text('description_ar')->nullable()->after('description');
            $table->longText('body_ar')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('contents', fn (Blueprint $t) => $t->dropColumn(['title_ar', 'description_ar']));
        Schema::table('lessons', fn (Blueprint $t) => $t->dropColumn(['title_ar', 'description_ar', 'body_ar']));
    }
};
