<?php

namespace Database\Seeders;

use App\Models\Insight;
use App\Models\Project;
use App\Models\Service;
use App\Models\Solution;
use App\Models\TeamRole;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    protected function data(string $file): array
    {
        $path = database_path('seeders/data/' . $file . '.json');

        return json_decode(file_get_contents($path), true) ?: [];
    }

    public function run(): void
    {
        foreach ($this->data('services') as $row) {
            $note = $row['note']['en'] ? $row['note'] : null;
            Service::updateOrCreate(['slug' => $row['slug']], [
                'num' => $row['num'],
                'icon' => $row['icon'],
                'title_en' => $row['title']['en'], 'title_fa' => $row['title']['fa'],
                'short_title_en' => $row['short_title']['en'], 'short_title_fa' => $row['short_title']['fa'],
                'subtitle_en' => $row['subtitle']['en'], 'subtitle_fa' => $row['subtitle']['fa'],
                'short_en' => $row['short']['en'], 'short_fa' => $row['short']['fa'],
                'intro_en' => $row['intro']['en'], 'intro_fa' => $row['intro']['fa'],
                'features' => $row['features'],
                'deliverables' => $note ? [$note] : [],
                'tech' => [],
                'cta_en' => $row['cta']['en'], 'cta_fa' => $row['cta']['fa'],
                'is_active' => true,
                'sort' => $row['sort'],
            ]);
        }

        foreach ($this->data('solutions') as $row) {
            Solution::updateOrCreate(['slug' => $row['slug']], [
                'num' => $row['num'],
                'title_en' => $row['title']['en'], 'title_fa' => $row['title']['fa'],
                'short_en' => $row['short']['en'], 'short_fa' => $row['short']['fa'],
                'challenge_en' => $row['challenge']['en'], 'challenge_fa' => $row['challenge']['fa'],
                'desc_en' => $row['desc']['en'], 'desc_fa' => $row['desc']['fa'],
                'features' => $row['features'],
                'visual' => $row['visual'],
                'cta_en' => $row['cta']['en'], 'cta_fa' => $row['cta']['fa'],
                'is_active' => true,
                'sort' => $row['sort'],
            ]);
        }

        foreach ($this->data('projects') as $row) {
            Project::updateOrCreate(['slug' => $row['slug']], [
                'title_en' => $row['title']['en'], 'title_fa' => $row['title']['fa'],
                'category' => $row['category'],
                'meta_en' => $row['meta']['en'], 'meta_fa' => $row['meta']['fa'],
                'tags' => $row['tags'],
                'summary_en' => $row['summary']['en'], 'summary_fa' => $row['summary']['fa'],
                'cover' => $row['cover'],
                'case_study' => $row['case_study'] ?? null,
                'is_featured' => $row['is_featured'],
                'is_concept' => $row['is_concept'],
                'is_active' => true,
                'sort' => $row['sort'] + 1,
            ]);
        }

        foreach ($this->data('insights') as $row) {
            Insight::updateOrCreate(['slug' => $row['slug']], [
                'category_en' => $row['category']['en'], 'category_fa' => $row['category']['fa'],
                'date_en' => $row['date']['en'], 'date_fa' => $row['date']['fa'],
                'title_en' => $row['title']['en'], 'title_fa' => $row['title']['fa'],
                'excerpt_en' => $row['excerpt']['en'] ?? null, 'excerpt_fa' => $row['excerpt']['fa'] ?? null,
                'body_en' => $row['body']['en'] ?? null, 'body_fa' => $row['body']['fa'] ?? null,
                'cover' => $row['cover'],
                'is_active' => true,
                'sort' => $row['sort'],
            ]);
        }

        foreach ($this->data('team_roles') as $row) {
            TeamRole::updateOrCreate(['num' => $row['num']], [
                'title_en' => $row['title']['en'], 'title_fa' => $row['title']['fa'],
                'desc_en' => $row['desc']['en'], 'desc_fa' => $row['desc']['fa'],
                'sort' => $row['sort'],
            ]);
        }
    }
}
