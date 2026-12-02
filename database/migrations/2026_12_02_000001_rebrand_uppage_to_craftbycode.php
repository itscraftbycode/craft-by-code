<?php

use App\Models\WebsiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function replaceBrand(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        return str_ireplace(
            ['UpPage Technology', 'UpPage Team', 'UpPage', 'hello@uppage.tech', 'uppage-technology', 'uppagetech'],
            ['CraftByCode', 'CraftByCode Team', 'CraftByCode', 'contact@craftbycode.in', 'craftbycode', 'craftbycode'],
            $text
        );
    }

    public function up(): void
    {
        if (Schema::hasTable('about_contents')) {
            DB::table('about_contents')->orderBy('id')->each(function ($row) {
                $updated = [
                    'title' => $this->replaceBrand($row->title),
                    'subtitle' => $this->replaceBrand($row->subtitle),
                    'content' => $this->replaceBrand($row->content),
                    'data' => $this->replaceBrand($row->data),
                ];

                if (
                    $updated['title'] !== $row->title ||
                    $updated['subtitle'] !== $row->subtitle ||
                    $updated['content'] !== $row->content ||
                    $updated['data'] !== $row->data
                ) {
                    DB::table('about_contents')->where('id', $row->id)->update($updated);
                }
            });
        }

        if (Schema::hasTable('testimonials')) {
            DB::table('testimonials')->orderBy('id')->each(function ($row) {
                $content = $this->replaceBrand($row->content);
                if ($content !== $row->content) {
                    DB::table('testimonials')->where('id', $row->id)->update(['content' => $content]);
                }
            });
        }

        if (Schema::hasTable('blog_posts')) {
            DB::table('blog_posts')->orderBy('id')->each(function ($row) {
                $updated = [
                    'author_name' => $this->replaceBrand($row->author_name),
                    'excerpt' => $this->replaceBrand($row->excerpt),
                    'content' => $this->replaceBrand($row->content),
                ];

                if (
                    $updated['author_name'] !== $row->author_name ||
                    $updated['excerpt'] !== $row->excerpt ||
                    $updated['content'] !== $row->content
                ) {
                    DB::table('blog_posts')->where('id', $row->id)->update($updated);
                }
            });
        }

        if (Schema::hasTable('website_settings')) {
            DB::table('website_settings')->orderBy('id')->each(function ($row) {
                $value = $this->replaceBrand($row->value);
                if ($value !== $row->value) {
                    DB::table('website_settings')->where('id', $row->id)->update(['value' => $value]);
                }
            });

            try {
                WebsiteSetting::clearSettingCache();
            } catch (\Throwable $e) {
                // Safe ignore during isolated migrations
            }
        }
    }

    public function down(): void
    {
        // Non-destructive brand normalization migration
    }
};
