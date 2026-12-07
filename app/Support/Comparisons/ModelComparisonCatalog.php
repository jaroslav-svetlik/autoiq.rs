<?php

namespace App\Support\Comparisons;

use App\Models\BlogPost;
use App\Support\Seo\VehicleLandingPages;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Builds the model comparison hub from published "Poređenje modela" blog posts.
 *
 * Car names are parsed from titles such as "Škoda Octavia ili Volkswagen Passat: …"
 * and normalised to a model family (brand + model, without engine or generation codes),
 * so "Golf 7" and "Volkswagen Golf VII 1.2 TSI" both become "Volkswagen Golf".
 */
class ModelComparisonCatalog
{
    public const CATEGORY = 'Poređenje modela';

    public const OTHER_SEGMENT = 'Ostala poređenja';

    /** Segment label => pattern matched against the title head and tags (first match wins). */
    private const SEGMENTS = [
        'SUV i crossover' => '/suv|crossover|terenac|4x4/u',
        'Limuzine' => '/limuzin|sedan/u',
        'Kompakti' => '/kompakt/u',
        'Porodični, karavani i monovolumeni' => '/porodi|karavan|monovolumen|sedam sedi/u',
        'Gradski i mali automobili' => '/grad|mali auto|prvi auto|kei/u',
        'Hibridi i električni' => '/hibrid|hybrid|električ|elektric/u',
    ];

    private const BRANDS = [
        'Alfa Romeo', 'Land Rover', 'Mercedes-Benz', 'Audi', 'BMW', 'Brilliance', 'Changan', 'Chery', 'Chevrolet',
        'Chrysler', 'Citroen', 'Cupra', 'Dacia', 'Daewoo', 'Daihatsu', 'Datsun', 'Dodge', 'DS', 'Fiat', 'Ford', 'Honda',
        'Hyundai', 'Isuzu', 'Jaguar', 'Jeep', 'Kia', 'Lada', 'Lancia', 'Lexus', 'Mazda', 'Mini', 'Mitsubishi', 'Nissan',
        'Opel', 'Peugeot', 'Porsche', 'Proton', 'Renault', 'Rover', 'Saab', 'Scion', 'Seat', 'Smart', 'SsangYong',
        'Subaru', 'Suzuki', 'Tata', 'Tesla', 'Toyota', 'Volkswagen', 'Volvo', 'Škoda',
    ];

    private const BRAND_ALIASES = [
        'vw' => 'Volkswagen',
        'citroën' => 'Citroen',
        'mercedes' => 'Mercedes-Benz',
        'skoda' => 'Škoda',
    ];

    /** Titles sometimes name only the model ("Golf 7 ili Audi A3"). */
    private const MODEL_BRANDS = [
        'golf' => 'Volkswagen', 'passat' => 'Volkswagen', 'polo' => 'Volkswagen', 'tiguan' => 'Volkswagen',
        'captur' => 'Renault', 'clio' => 'Renault', 'megane' => 'Renault', 'sandero' => 'Dacia', 'duster' => 'Dacia',
        'kamiq' => 'Škoda', 'octavia' => 'Škoda', 'fabia' => 'Škoda', 'ibiza' => 'Seat', 'leon' => 'Seat',
        'corolla' => 'Toyota', 'yaris' => 'Toyota', 'auris' => 'Toyota', 'i10' => 'Hyundai', 'i20' => 'Hyundai',
        'i30' => 'Hyundai', 'astra' => 'Opel', 'corsa' => 'Opel', 'focus' => 'Ford', 'fiesta' => 'Ford',
        'qashqai' => 'Nissan', 'ceed' => 'Kia', 'sportage' => 'Kia',
    ];

    /** Model name normalisation after brand detection, keyed by lowercase model. */
    private const MODEL_ALIASES = [
        'golf 7' => 'Golf',
        'c' => 'C klasa',
        "cee'd" => 'Ceed',
        "pro cee'd" => 'ProCeed',
        'serija 5' => 'Serija 5',
        'serija 2 active tourer' => 'Serija 2 Active Tourer',
    ];

    /** Tokens after the first model word that describe engine, generation or body, not the model family. */
    private const SPEC_TOKEN = '/^(\d+\.\d+|\d{2,4}(-\d{4})?|[IVX]{1,4}|[A-Z]|[A-Z]{1,2}\d{1,3}|E\d{3}|XP\d+|BC\d|BP|BM|BN|CD|Mk\d+|MPI|TSI|TDI|TFSI|dCi|CRDi|HDi|TCe|SCe|VTi|Ti-VCT|EcoBoost|T-GDi|PureTech|Hybrid|hibrid|sedan|karavan|hečbek)$/u';

    /** @var Collection<int, array{post: BlogPost, cars: array<string, string>, segment: string, label: string}>|null */
    private ?Collection $comparisons = null;

    /**
     * @return Collection<int, array{post: BlogPost, cars: array<string, string>, segment: string, label: string}>
     */
    public function comparisons(): Collection
    {
        return $this->comparisons ??= BlogPost::query()
            ->published()
            ->where('category', self::CATEGORY)
            ->select(['id', 'title', 'slug', 'category', 'tags', 'excerpt', 'cover_image_path', 'cover_image_alt', 'reading_time_minutes', 'published_at', 'updated_at'])
            ->orderBy('title')
            ->get()
            ->map(function (BlogPost $post) {
                $cars = self::carsFromTitle($post->title);

                return [
                    'post' => $post,
                    'cars' => $cars,
                    'segment' => self::segmentFor($post),
                    'label' => trim(Str::before($post->title, ':')),
                ];
            })
            ->filter(fn (array $comparison) => count($comparison['cars']) >= 2)
            ->values();
    }

    /**
     * @return array<string, string> car key => label, sorted by label
     */
    public function cars(): array
    {
        return $this->comparisons()
            ->flatMap(fn (array $comparison) => $comparison['cars'])
            ->sort(fn (string $a, string $b) => strcmp(Str::ascii($a), Str::ascii($b)))
            ->all();
    }

    public function hasCar(string $key): bool
    {
        return array_key_exists($key, $this->cars());
    }

    public function label(string $key): ?string
    {
        return $this->cars()[$key] ?? null;
    }

    /**
     * @return Collection<int, array{post: BlogPost, cars: array<string, string>, segment: string, label: string}>
     */
    public function featuring(string ...$keys): Collection
    {
        return $this->comparisons()
            ->filter(fn (array $comparison) => collect($keys)->every(fn (string $key) => array_key_exists($key, $comparison['cars'])))
            ->values();
    }

    /**
     * @return Collection<string, Collection<int, array{post: BlogPost, cars: array<string, string>, segment: string, label: string}>>
     */
    public function bySegment(): Collection
    {
        $order = [...array_keys(self::SEGMENTS), self::OTHER_SEGMENT];

        return $this->comparisons()
            ->groupBy('segment')
            ->sortBy(fn (Collection $items, string $segment) => array_search($segment, $order, true));
    }

    /**
     * Comparisons where every car has a model landing page: the models people search for most in Serbia.
     *
     * @return Collection<int, array{post: BlogPost, cars: array<string, string>, segment: string, label: string}>
     */
    public function popular(int $limit = 9): Collection
    {
        return $this->comparisons()
            ->filter(fn (array $comparison) => collect($comparison['cars'])->keys()->every(fn (string $key) => $this->landingPage($key) !== null))
            ->sortByDesc(fn (array $comparison) => $comparison['post']->published_at)
            ->take($limit)
            ->values();
    }

    /**
     * @return array{brand: string, model: string, segment: string, intent: string, checks: array<int, string>}|null
     */
    public function landingPage(string $key): ?array
    {
        // key() applies MODEL_ALIASES, so the "Golf 7" landing page matches the "Volkswagen Golf" family.
        return collect(VehicleLandingPages::all())
            ->first(fn (array $page) => self::key($page['brand'], $page['model']) === $key);
    }

    /**
     * @return array<string, string> car key => "Brand Model"
     */
    public static function carsFromTitle(string $title): array
    {
        $head = trim(Str::before($title, ':'));
        $parts = preg_split('/\s+ili\s+|,\s+/u', $head) ?: [];

        if (count($parts) < 2) {
            return [];
        }

        return collect($parts)
            ->map(fn (string $part) => self::normaliseCar($part))
            ->filter()
            ->mapWithKeys(fn (array $car) => [$car['key'] => $car['label']])
            ->all();
    }

    /**
     * @return array{key: string, label: string}|null
     */
    public static function normaliseCar(string $raw): ?array
    {
        $raw = trim(preg_replace('/\s+/u', ' ', $raw) ?? '');
        $raw = preg_replace('/^Mazda(\d)\b/u', 'Mazda $1', $raw) ?? $raw;

        if ($raw === '') {
            return null;
        }

        [$brand, $model] = self::splitBrand($raw);
        $model = self::modelFamily($model);

        if ($model === '') {
            return null;
        }

        $brand ??= self::MODEL_BRANDS[Str::lower(Str::before($model, ' '))] ?? null;
        $label = trim(($brand ? $brand.' ' : '').$model);

        return ['key' => self::key($brand ?? '', $model), 'label' => $label];
    }

    /** Serbian count agreement: 1, 21, 161 poređenje; 2, 5, 11, 112 poređenja. */
    public static function countLabel(int $count): string
    {
        $word = $count % 10 === 1 && $count % 100 !== 11 ? 'poređenje' : 'poređenja';

        return "{$count} {$word}";
    }

    public static function key(string $brand, string $model): string
    {
        $model = self::MODEL_ALIASES[Str::lower($model)] ?? $model;

        return Str::slug(Str::ascii(trim($brand.' '.$model)));
    }

    /**
     * @return array{0: string|null, 1: string}
     */
    private static function splitBrand(string $raw): array
    {
        $lower = Str::lower($raw);

        foreach (self::BRAND_ALIASES as $alias => $brand) {
            if (str_starts_with($lower, $alias.' ')) {
                return [$brand, trim(substr($raw, strlen($alias)))];
            }
        }

        foreach (self::BRANDS as $brand) {
            if (str_starts_with($lower, Str::lower($brand).' ')) {
                return [$brand, trim(substr($raw, strlen($brand)))];
            }
        }

        return [null, $raw];
    }

    private static function modelFamily(string $model): string
    {
        $tokens = explode(' ', $model);
        $kept = [array_shift($tokens)];

        foreach ($tokens as $token) {
            if (preg_match(self::SPEC_TOKEN, $token)) {
                break;
            }

            $kept[] = $token;
        }

        $family = trim(implode(' ', $kept));

        return self::MODEL_ALIASES[Str::lower($family)] ?? $family;
    }

    private static function segmentFor(BlogPost $post): string
    {
        $haystack = Str::lower(Str::before($post->title, ':').' '.implode(' ', (array) $post->tags));

        foreach (self::SEGMENTS as $segment => $pattern) {
            if (preg_match($pattern, $haystack)) {
                return $segment;
            }
        }

        return self::OTHER_SEGMENT;
    }
}
