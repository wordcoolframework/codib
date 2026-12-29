<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Solution;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /lang/',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function sitemap(): Response
    {
        $base = rtrim(url('/'), '/');

        // Latest content change across editable data, used for static pages.
        $stamps = collect([
            Project::max('updated_at'),
            Insight::max('updated_at'),
            Service::max('updated_at'),
            Solution::max('updated_at'),
            Setting::max('updated_at'),
        ])->filter()->map(fn ($date) => strtotime((string) $date))->filter();

        $lastmod = $stamps->isNotEmpty() ? date(DATE_ATOM, (int) $stamps->max()) : null;

        $pages = [
            ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $base . '/services', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => $base . '/solutions', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => $base . '/work', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $base . '/about', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $base . '/start-project', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $projects = Project::where('is_active', true)->orderBy('sort')->get();
        $insights = Insight::where('is_active', true)->orderBy('sort')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($pages as $page) {
            $xml .= $this->urlEntry($page['loc'], $page['priority'], $page['changefreq'], $lastmod);
        }

        foreach ($projects as $project) {
            $xml .= $this->urlEntry(
                $base . '/work/' . $project->slug,
                '0.8',
                'monthly',
                optional($project->updated_at)->toAtomString()
            );
        }

        foreach ($insights as $insight) {
            $xml .= $this->urlEntry(
                $base . '/insights/' . $insight->slug,
                '0.7',
                'monthly',
                optional($insight->updated_at)->toAtomString()
            );
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * One URL entry per language (EN and FA), each with hreflang alternates.
     */
    protected function urlEntry(string $loc, string $priority, string $changefreq, ?string $lastmod): string
    {
        $fa = $loc . '?lang=fa';
        $out = '';

        foreach ([$loc, $fa] as $href) {
            $out .= "  <url>\n";
            $out .= '    <loc>' . $this->esc($href) . "</loc>\n";
            if ($lastmod) {
                $out .= '    <lastmod>' . $this->esc($lastmod) . "</lastmod>\n";
            }
            $out .= '    <changefreq>' . $changefreq . "</changefreq>\n";
            $out .= '    <priority>' . $priority . "</priority>\n";
            $out .= '    <xhtml:link rel="alternate" hreflang="en" href="' . $this->esc($loc) . "\"/>\n";
            $out .= '    <xhtml:link rel="alternate" hreflang="fa" href="' . $this->esc($fa) . "\"/>\n";
            $out .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $this->esc($loc) . "\"/>\n";
            $out .= "  </url>\n";
        }

        return $out;
    }

    protected function esc(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
