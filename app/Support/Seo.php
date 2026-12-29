<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Support\Str;

/**
 * Builds SEO metadata (title, description, canonical, hreflang alternates,
 * Open Graph / Twitter fields and JSON-LD structured data) for every page.
 */
class Seo
{
    public static function forCurrentRoute(): array
    {
        $locale = app()->getLocale();
        $site = setting('site_name', 'CODIB');
        $tagline = setting('site_tagline', 'Digital Solutions for a Smarter Future');
        $current = url()->current();

        $base = [
            'site_name' => $site,
            'locale' => $locale === 'fa' ? 'fa_IR' : 'en_US',
            'locale_alt' => $locale === 'fa' ? 'en_US' : 'fa_IR',
            'html_locale' => $locale,
            'type' => 'website',
            'robots' => 'index,follow',
            'image' => asset(config('seo.og_image', 'images/og-cover.png')),
            'image_width' => config('seo.og_image_width', 1200),
            'image_height' => config('seo.og_image_height', 630),
            'image_alt' => setting('site_name', 'CODIB') . ' — ' . $tagline,
            'alternates' => [
                'en' => $current,
                'fa' => $current . '?lang=fa',
                'x-default' => $current,
            ],
            'canonical' => $locale === 'fa' ? $current . '?lang=fa' : $current,
            'jsonld' => [],
        ];

        if (request()->routeIs('home')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.home.title') ?? $site . ' — ' . $tagline,
                'description' => self::setting('seo.home.description') ?? (string) text('home.hero.lead'),
                'page_type' => 'WebPage',
            ]);

            return self::withGraph($seo, [
                self::organization($site, $base['image']),
                self::website($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [['name' => text('nav.home'), 'url' => route('home')]]),
            ]);
        }

        if (request()->routeIs('about')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.about.title') ?? text('about.hero.eyebrow') . ' — ' . $site,
                'description' => self::setting('seo.about.description') ?? (string) text('about.hero.caption'),
                'page_type' => 'AboutPage',
            ]);

            return self::withGraph($seo, [
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.about'), 'url' => route('about')],
                ]),
            ]);
        }

        if (request()->routeIs('services')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.services.title') ?? text('services.hero.title1') . ' ' . text('services.hero.title2') . ' — ' . $site,
                'description' => self::setting('seo.services.description') ?? (string) text('services.hero.lead'),
                'page_type' => 'CollectionPage',
            ]);

            $items = [];
            foreach (\App\Models\Service::active()->get() as $i => $service) {
                $items[] = [
                    '@type' => 'Service',
                    'position' => $i + 1,
                    'name' => $service->tr('title'),
                    'description' => $service->tr('short'),
                    'url' => route('services') . '#s' . ($i + 1),
                    'provider' => ['@id' => url('/') . '/#organization'],
                ];
            }

            return self::withGraph($seo, array_filter([
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.services'), 'url' => route('services')],
                ]),
                $items ? ['@type' => 'ItemList', 'name' => text('home.services.title'), 'itemListElement' => $items] : null,
            ]));
        }

        if (request()->routeIs('solutions')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.solutions.title') ?? text('solutions.hero.title1') . ' ' . text('solutions.hero.title2') . ' — ' . $site,
                'description' => self::setting('seo.solutions.description') ?? (string) text('solutions.hero.lead'),
                'page_type' => 'CollectionPage',
            ]);

            $items = [];
            foreach (\App\Models\Solution::active()->get() as $i => $solution) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $solution->tr('title'),
                    'description' => $solution->tr('desc'),
                    'url' => route('solutions') . '#' . $solution->slug,
                ];
            }

            return self::withGraph($seo, array_filter([
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.solutions'), 'url' => route('solutions')],
                ]),
                $items ? ['@type' => 'ItemList', 'name' => text('home.solutions.title'), 'itemListElement' => $items] : null,
            ]));
        }

        if (request()->routeIs('work')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.work.title') ?? text('work.hero.title1') . ' ' . text('work.hero.title2') . ' — ' . $site,
                'description' => self::setting('seo.work.description') ?? (string) text('work.hero.lead'),
                'page_type' => 'CollectionPage',
            ]);

            $items = [];
            foreach (\App\Models\Project::active()->get() as $i => $project) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $project->tr('title'),
                    'description' => $project->tr('summary'),
                    'url' => route('case-study', $project->slug),
                ];
            }

            return self::withGraph($seo, array_filter([
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.work'), 'url' => route('work')],
                ]),
                $items ? ['@type' => 'ItemList', 'name' => text('home.work.title'), 'itemListElement' => $items] : null,
            ]));
        }

        if (request()->routeIs('case-study')) {
            $slug = (string) request()->route('slug');
            $project = Project::where('slug', $slug)->where('is_active', true)->first();

            if (! $project) {
                return self::fallback($base, $site, 'noindex,follow');
            }

            $seo = array_merge($base, [
                'title' => $project->tr('title') . ' — ' . $site,
                'description' => (string) $project->tr('summary'),
                'type' => 'article',
                'page_type' => 'WebPage',
            ]);

            if ($project->cover_url) {
                $seo['image'] = $project->cover_url;
                $seo['image_width'] = null;
                $seo['image_height'] = null;
                $seo['image_alt'] = $project->cover_alt_text;
            }

            $caseStudy = [
                '@type' => 'CreativeWork',
                'name' => $project->tr('title'),
                'headline' => $project->tr('title'),
                'description' => $project->tr('summary'),
                'url' => $seo['canonical'],
                'mainEntityOfPage' => $seo['canonical'],
                'genre' => $project->tr('meta'),
                'inLanguage' => $seo['html_locale'],
                'creator' => ['@id' => url('/') . '/#organization'],
                'publisher' => ['@id' => url('/') . '/#organization'],
                'keywords' => implode(', ', $project->trList('tags')),
                'image' => $seo['image'],
                'datePublished' => optional($project->created_at)->toAtomString(),
                'dateModified' => optional($project->updated_at)->toAtomString(),
            ];

            return self::withGraph($seo, [
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.work'), 'url' => route('work')],
                    ['name' => $project->tr('title'), 'url' => route('case-study', $project->slug)],
                ]),
                array_filter($caseStudy, fn ($value) => $value !== null && $value !== ''),
            ]);
        }

        if (request()->routeIs('insight')) {
            $slug = (string) request()->route('slug');
            $insight = \App\Models\Insight::where('slug', $slug)->where('is_active', true)->first();

            if (! $insight) {
                return self::fallback($base, $site, 'noindex,follow');
            }

            $bodyText = trim(preg_replace('/\s+/', ' ', strip_tags((string) $insight->tr('body'))));
            $description = (string) $insight->tr('excerpt') ?: Str::limit($bodyText, 160);

            $seo = array_merge($base, [
                'title' => $insight->tr('title') . ' — ' . $site,
                'description' => $description,
                'type' => 'article',
                'page_type' => 'WebPage',
            ]);

            $article = array_filter([
                '@type' => 'BlogPosting',
                '@id' => $seo['canonical'] . '#article',
                'headline' => $insight->tr('title'),
                'description' => self::description($seo),
                'articleSection' => $insight->tr('category'),
                'inLanguage' => $seo['html_locale'],
                'url' => $seo['canonical'],
                'mainEntityOfPage' => $seo['canonical'],
                'image' => $seo['image'],
                'author' => ['@id' => url('/') . '/#organization'],
                'publisher' => ['@id' => url('/') . '/#organization'],
                'datePublished' => optional($insight->created_at)->toAtomString(),
                'dateModified' => optional($insight->updated_at)->toAtomString(),
            ]);

            $insightsLabel = trim((string) text('nav.insights')) ?: (is_fa() ? 'مقالات' : 'Insights');

            return self::withGraph($seo, [
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => $insightsLabel, 'url' => route('home') . '#insights'],
                    ['name' => $insight->tr('title'), 'url' => route('insight', $insight->slug)],
                ]),
                $article,
            ]);
        }

        if (request()->routeIs('start-project')) {
            $seo = array_merge($base, [
                'title' => self::setting('seo.start.title') ?? text('start.hero.title1') . ' ' . text('start.hero.title2') . ' — ' . $site,
                'description' => self::setting('seo.start.description') ?? (string) text('start.hero.lead'),
                'page_type' => 'ContactPage',
            ]);

            return self::withGraph($seo, [
                self::organization($site, $base['image']),
                self::webPage($seo, $site),
                self::breadcrumbs($seo, [
                    ['name' => text('nav.home'), 'url' => route('home')],
                    ['name' => text('nav.start'), 'url' => route('start-project')],
                ]),
            ]);
        }

        return self::fallback($base, $site, 'noindex,follow');
    }

    protected static function fallback(array $base, string $site, string $robots): array
    {
        return array_merge($base, [
            'title' => (is_fa() ? 'صفحه پیدا نشد' : 'Page not found') . ' — ' . $site,
            'description' => is_fa()
                ? 'صفحه‌ای که دنبال آن بودید پیدا نشد. از صفحه اصلی یا فهرست خدمات ادامه دهید.'
                : 'The page you are looking for was not found. Continue from the home page or the services page.',
            'robots' => $robots,
            'page_type' => 'WebPage',
            'jsonld' => [],
        ]);
    }

    protected static function setting(string $key): ?string
    {
        $value = setting($key);

        return $value !== null && trim($value) !== '' ? $value : null;
    }

    protected static function withGraph(array $seo, array $nodes): array
    {
        $seo['jsonld'] = [
            '@context' => 'https://schema.org',
            '@graph' => array_values(array_filter($nodes)),
        ];

        return $seo;
    }

    protected static function description(array $seo): string
    {
        return Str::limit(preg_replace('/\s+/', ' ', trim((string) $seo['description'])), 160, '…');
    }

    protected static function organization(string $site, string $image): array
    {
        $org = config('seo.organization', []);

        // Contact phones from settings, converted to international format.
        $phones = function_exists('contact_phones') ? contact_phones() : [];
        $points = [];
        foreach ($phones as $phone) {
            $tel = preg_replace('/[^0-9+]/', '', $phone['tel']);
            if (str_starts_with($tel, '0')) {
                $tel = '+98' . substr($tel, 1);
            }
            if ($tel !== '') {
                $points[] = [
                    '@type' => 'ContactPoint',
                    'telephone' => $tel,
                    'contactType' => 'sales',
                    'availableLanguage' => ['English', 'Persian'],
                ];
            }
        }

        return array_filter([
            '@type' => 'Organization',
            '@id' => url('/') . '/#organization',
            'name' => $org['name'] ?? $site,
            'legalName' => $org['legal_name'] ?? $site,
            'url' => url('/') . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
                'width' => 512,
                'height' => 512,
            ],
            'image' => $image,
            'description' => (string) text($org['description_key'] ?? 'brand.tagline'),
            'email' => $org['email'] ?? null,
            'telephone' => $points[0]['telephone'] ?? null,
            'contactPoint' => $points ?: null,
            'sameAs' => $org['same_as'] ?? null,
        ]);
    }

    protected static function website(string $site, string $image): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/') . '/#website',
            'url' => url('/') . '/',
            'name' => $site,
            'description' => (string) setting('site_tagline', 'Digital Solutions for a Smarter Future'),
            'publisher' => ['@id' => url('/') . '/#organization'],
            'inLanguage' => ['en', 'fa'],
        ];
    }

    protected static function webPage(array $seo, string $site): array
    {
        return [
            '@type' => $seo['page_type'] ?? 'WebPage',
            '@id' => $seo['canonical'] . '#webpage',
            'url' => $seo['canonical'],
            'name' => $seo['title'],
            'description' => self::description($seo),
            'isPartOf' => ['@id' => url('/') . '/#website'],
            'about' => ['@id' => url('/') . '/#organization'],
            'inLanguage' => $seo['html_locale'],
            'primaryImageOfPage' => array_filter([
                '@type' => 'ImageObject',
                'url' => $seo['image'],
                'width' => $seo['image_width'] ?? null,
                'height' => $seo['image_height'] ?? null,
            ], fn ($value) => $value !== null && $value !== ''),
        ];
    }

    protected static function breadcrumbs(array $seo, array $crumbs): array
    {
        $items = [];
        foreach ($crumbs as $i => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => (string) $crumb['name'],
                'item' => $crumb['url'],
            ];
        }

        return [
            '@type' => 'BreadcrumbList',
            '@id' => $seo['canonical'] . '#breadcrumb',
            'itemListElement' => $items,
        ];
    }
}
