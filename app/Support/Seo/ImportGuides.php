<?php

namespace App\Support\Seo;

use App\Models\BlogPost;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Country import guides ("Uvoz auta iz …") and the /uvoz-automobila hub.
 *
 * Decisions from Search Console (Sep–Dec 2026):
 * - REDIRECTS: duplicate guides for the same country point to the stronger one (301).
 * - NOINDEX: templated guides for distant markets with at most 3 impressions in 3 months.
 *   They stay reachable for readers but leave the index, the sitemap and the hub.
 */
class ImportGuides
{
    public const SLUG_PATTERN = '/^uvoz-auta-(?:iz|sa)-(.+?)-kada-/';

    /** @var array<string, string> weaker duplicate slug => kept slug */
    public const REDIRECTS = [
        'uvoz-auta-iz-svedske-kada-uredna-bezbednost-trazi-proveru-zime-soli-i-porekla' => 'uvoz-auta-iz-svedske-kada-uredan-servis-trazi-proveru-korozije-i-opreme',
        'uvoz-auta-iz-slovenije-kada-blizina-trazi-proveru-papira-relacija-i-prave-racunice' => 'uvoz-auta-iz-slovenije-kada-blizina-trzista-ne-znaci-laksu-proveru',
        'uvoz-auta-iz-portugala-kada-sunce-i-niza-cena-traze-proveru-klime-limarije-i-papira' => 'uvoz-auta-iz-portugalije-kada-topla-klima-ne-znaci-automatski-mirnu-kupovinu',
        'uvoz-auta-iz-malte-kada-malo-ostrvo-trazi-proveru-volana-vlage-i-papira' => 'uvoz-auta-iz-malte-kada-ostrvska-klima-trazi-proveru-korozije-papira-i-transporta',
    ];

    /** Country keys (from the slug) whose guides are noindex. */
    public const NOINDEX_COUNTRIES = [
        'jermenije', 'tadzikistana', 'butana', 'nepala', 'jordana', 'surinama', 'gvajane', 'zelenortskih-ostrva',
        'fidzija', 'madagaskara', 'belizea', 'sao-tome-i-prinsipea', 'mauricijusa', 'grenlanda', 'vanuatua',
        'esvatinija', 'tunisa', 'gabona', 'liberije', 'senegala', 'ekvadora', 'laosa', 'ruande',
    ];

    /** Strongest guides in Search Console, shown first on the hub. */
    public const FEATURED_COUNTRIES = [
        'juzne-koreje', 'norveske', 'nemacke', 'belgije', 'italije', 'albanije', 'ujedinjenih-arapskih-emirata', 'slovacke',
    ];

    /** @var array<string, array<int, string>> region => country keys, in display order */
    public const REGIONS = [
        'Nemačka i zapadna Evropa' => ['nemacke', 'austrije', 'svajcarske', 'holandije', 'belgije', 'luksemburga', 'lihtenstajna', 'francuske', 'irske'],
        'Južna Evropa' => ['italije', 'spanije', 'portugalije', 'grcke', 'malte', 'kipra', 'san-marina'],
        'Skandinavija i Baltik' => ['norveske', 'svedske', 'danske', 'finske', 'islanda', 'estonije', 'letonije', 'litvanije'],
        'Srednja i istočna Evropa' => ['poljske', 'ceske', 'slovacke', 'madjarske', 'slovenije', 'hrvatske', 'rumunije', 'bugarske', 'ukrajine', 'moldavije', 'belorusije'],
        'Zapadni Balkan' => ['bosne-i-hercegovine', 'crne-gore', 'severne-makedonije', 'albanije'],
    ];

    public const OTHER_REGION = 'Azija, Bliski istok i ostale zemlje';

    /** General articles about buying an imported car, linked from the hub. */
    public const GENERAL_GUIDES = [
        'svez-uvoz-oglas-provera-polovni-auto',
        'euro-6-dizel-iz-uvoza-kada-niska-potrosnja-ne-opravdava-emisijski-rizik',
    ];

    /** "za 21 zemlju", "za 24 zemlje", "za 50 zemalja" */
    public static function countriesLabel(int $count): string
    {
        $word = match (true) {
            $count % 10 === 1 && $count % 100 !== 11 => 'zemlju',
            in_array($count % 10, [2, 3, 4], true) && ! in_array($count % 100, [12, 13, 14], true) => 'zemlje',
            default => 'zemalja',
        };

        return "{$count} {$word}";
    }

    public static function countryKey(string $slug): ?string
    {
        return preg_match(self::SLUG_PATTERN, $slug, $matches) ? $matches[1] : null;
    }

    public static function isCountryGuide(string $slug): bool
    {
        return self::countryKey($slug) !== null;
    }

    public static function isNoindex(string $slug): bool
    {
        return in_array(self::countryKey($slug), self::NOINDEX_COUNTRIES, true);
    }

    public static function isRedirected(string $slug): bool
    {
        return array_key_exists($slug, self::REDIRECTS);
    }

    /** Slugs that must not appear in the sitemap or on the hub. */
    public static function excludedFromIndex(string $slug): bool
    {
        return self::isNoindex($slug) || self::isRedirected($slug);
    }

    public static function regionFor(string $countryKey): string
    {
        foreach (self::REGIONS as $region => $countries) {
            if (in_array($countryKey, $countries, true)) {
                return $region;
            }
        }

        return self::OTHER_REGION;
    }

    /** "Uvoz auta iz Švedske: kada …" => "Uvoz auta iz Švedske" */
    public static function label(BlogPost $post): string
    {
        return trim(Str::before($post->title, ':'));
    }

    /**
     * Indexable country guides, one per country.
     *
     * @return Collection<int, BlogPost>
     */
    public static function guides(): Collection
    {
        return BlogPost::query()
            ->published()
            ->where('slug', 'like', 'uvoz-auta-%')
            ->select(['id', 'title', 'slug', 'category', 'excerpt', 'cover_image_path', 'cover_image_alt', 'reading_time_minutes', 'published_at', 'updated_at'])
            ->orderBy('title')
            ->get()
            ->filter(fn (BlogPost $post) => self::isCountryGuide($post->slug) && ! self::excludedFromIndex($post->slug))
            ->unique(fn (BlogPost $post) => self::countryKey($post->slug))
            ->values();
    }

    /**
     * @param  Collection<int, BlogPost>  $guides
     * @return Collection<string, Collection<int, BlogPost>>
     */
    public static function byRegion(Collection $guides): Collection
    {
        $order = [...array_keys(self::REGIONS), self::OTHER_REGION];

        return $guides
            ->groupBy(fn (BlogPost $post) => self::regionFor(self::countryKey($post->slug)))
            ->map(fn (Collection $posts, string $region) => $region === self::OTHER_REGION
                ? $posts->values()
                : $posts->sortBy(fn (BlogPost $post) => array_search(self::countryKey($post->slug), self::REGIONS[$region], true))->values())
            ->sortBy(fn (Collection $posts, string $region) => array_search($region, $order, true));
    }

    /**
     * @param  Collection<int, BlogPost>  $guides
     * @return Collection<int, BlogPost>
     */
    public static function featured(Collection $guides): Collection
    {
        return $guides
            ->filter(fn (BlogPost $post) => in_array(self::countryKey($post->slug), self::FEATURED_COUNTRIES, true))
            ->sortBy(fn (BlogPost $post) => array_search(self::countryKey($post->slug), self::FEATURED_COUNTRIES, true))
            ->values();
    }
}
