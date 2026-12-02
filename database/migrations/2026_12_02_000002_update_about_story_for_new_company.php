<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('about_contents')) {
            return;
        }

        $newStory = "CraftByCode was founded by passionate engineers and designers who believe great software starts with clean code, honest communication, and real attention to detail.\nAs a newly established digital studio, we focus on building fast, reliable, and user-friendly websites, web applications, and custom software tailored to help growing businesses succeed online.";

        $story = DB::table('about_contents')->where('section_key', 'story')->first();

        if ($story && (
            str_contains((string) $story->content, '5+ years') ||
            str_contains((string) $story->content, 'unicorns') ||
            str_contains((string) $story->content, 'overpromised and underdelivered')
        )) {
            DB::table('about_contents')
                ->where('id', $story->id)
                ->update(['content' => $newStory]);
        }
    }

    public function down(): void
    {
        // Non-destructive content update
    }
};
