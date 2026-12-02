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

        $newIntro = 'CraftByCode is a modern web and software development studio built with a passion for clean code and thoughtful design. We work closely with startups, small businesses, and growing brands to turn ideas into fast, reliable websites and digital products.';

        $intro = DB::table('about_contents')->where('section_key', 'intro')->first();

        if ($intro && (
            str_contains((string) $intro->content, 'high-velocity digital solutions') ||
            str_contains((string) $intro->content, 'measurable ROI')
        )) {
            DB::table('about_contents')
                ->where('id', $intro->id)
                ->update(['content' => $newIntro]);
        }
    }

    public function down(): void
    {
        // Non-destructive content update
    }
};
