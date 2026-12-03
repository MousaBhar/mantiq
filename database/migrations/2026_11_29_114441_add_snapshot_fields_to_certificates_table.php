<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('recipient_name')->nullable();
            $table->string('course_title')->nullable();
        });

        DB::table('certificates')
            ->leftJoin('users', 'certificates.user_id', '=', 'users.id')
            ->leftJoin('contents', 'certificates.content_id', '=', 'contents.id')
            ->select([
                'certificates.id as id',
                'users.name as recipient_name',
                'contents.title as course_title',
            ])
            ->orderBy('certificates.id')
            ->chunk(100, function ($certificates) {
                foreach ($certificates as $certificate) {
                    DB::table('certificates')
                        ->where('id', $certificate->id)
                        ->update([
                            'recipient_name' => $certificate->recipient_name,
                            'course_title' => $certificate->course_title,
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn([
                'recipient_name',
                'course_title',
            ]);
        });
    }
};
