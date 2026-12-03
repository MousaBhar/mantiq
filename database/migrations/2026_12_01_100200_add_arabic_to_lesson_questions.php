<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_questions', function (Blueprint $table) {
            $table->text('question_ar')->nullable()->after('question');
            $table->json('options_ar')->nullable()->after('options');
            $table->text('explanation_ar')->nullable()->after('explanation');
        });
    }

    public function down(): void
    {
        Schema::table('lesson_questions', fn (Blueprint $t) => $t->dropColumn(['question_ar', 'options_ar', 'explanation_ar']));
    }
};
