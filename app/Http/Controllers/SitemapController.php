<?php

namespace App\Http\Controllers;

use App\Models\Project;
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
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $base = rtrim(url('/'), '/');

        $pages = [
            ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'weekly', 'lastmod' => null],
            ['loc' => $base . '/services', 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => null],
            ['loc' => $base . '/solutions', 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => null],
            ['loc' => $base . '/work', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => null],
            ['loc' => $base . '/about', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => null],
            ['loc' => $base . '/start-project', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => null],
        ];

        $projects = Project::where('is_active', true)->orderBy('sort')->get();
        $insights = \App\Models\Insight::where('is_active', true)->orderBy('sort')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($pages as $page) {
            $xml .= $this->urlEntry($page['loc'], $page['priority'], $page['changefreq'], $page['lastmod']);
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

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    protected function urlEntry(string $loc, string $priority, string $changefreq, ?string $lastmod): string
    {
        $out = "  <url>\n";
        $out .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
        if ($lastmod) {
            $out .= '    <lastmod>' . $lastmod . "</lastmod>\n";
        }
        $out .= '    <changefreq>' . $changefreq . "</changefreq>\n";
        $out .= '    <priority>' . $priority . "</priority>\n";
        $out .= '    <xhtml:link rel="alternate" hreflang="en" href="' . htmlspecialchars($loc, ENT_XML1) . "\"/>\n";
        $out .= '    <xhtml:link rel="alternate" hreflang="fa" href="' . htmlspecialchars($loc . '?lang=fa', ENT_XML1) . "\"/>\n";
        $out .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($loc, ENT_XML1) . "\"/>\n";
        $out .= "  </url>\n";

        return $out;
    }
}
