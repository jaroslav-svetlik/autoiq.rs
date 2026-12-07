<?php

namespace App\Livewire\Pages;

use App\Support\Comparisons\ModelComparisonCatalog;
use App\Support\Seo\VehicleLandingPages;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;

class ComparePage extends PageComponent
{
    /** Untyped on purpose: crafted query strings may send arrays; they are reset to '' below. */
    #[Url(as: 'prvi', except: '')]
    public $first = '';

    #[Url(as: 'drugi', except: '')]
    public $second = '';

    protected ModelComparisonCatalog $catalog;

    public function boot(ModelComparisonCatalog $catalog): void
    {
        $this->catalog = $catalog;
    }

    public function mount(): void
    {
        $this->sanitize();
    }

    public function updated(): void
    {
        $this->sanitize();
    }

    public function swap(): void
    {
        [$this->first, $this->second] = [$this->second, $this->first];
    }

    public function clear(): void
    {
        $this->reset('first', 'second');
    }

    protected function sanitize(): void
    {
        foreach (['first', 'second'] as $property) {
            $value = $this->{$property};
            $this->{$property} = is_string($value) && $this->catalog->hasCar($value) ? $value : '';
        }
    }

    protected function title(): string
    {
        return 'Uporedi automobile: '.ModelComparisonCatalog::countLabel($this->catalog->comparisons()->count()).' polovnih modela | AutoIQ';
    }

    protected function meta(): array
    {
        return [
            ...parent::meta(),
            'description' => 'Izaberi dva modela i pročitaj AutoIQ poređenje polovnih automobila: motori i menjači, troškovi održavanja, prostor i šta proveriti pre kupovine.',
            'canonical' => route('compare'),
            'robots' => request()->query() === [] && $this->first === '' && $this->second === '' ? 'index,follow' : 'noindex,follow',
        ];
    }

    protected function jsonLd(): array
    {
        $url = route('compare');

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Uporedi automobile',
            'url' => $url,
            'isPartOf' => ['@type' => 'WebSite', 'name' => 'AutoIQ', 'url' => route('home')],
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => $this->catalog->popular()->values()->map(fn (array $comparison, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $comparison['label'],
                    'url' => route('blog.show', $comparison['post']),
                ])->all(),
            ],
        ], [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'AutoIQ', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Uporedi automobile', 'item' => $url],
            ],
        ]];
    }

    /**
     * @return array<int, array{key: string, label: string, comparisons: \Illuminate\Support\Collection, landing: string|null}>
     */
    protected function selectedCars(): array
    {
        return collect([$this->first, $this->second])
            ->filter()
            ->unique()
            ->map(function (string $key) {
                $landingPage = $this->catalog->landingPage($key);

                return [
                    'key' => $key,
                    'label' => $this->catalog->label($key),
                    'comparisons' => $this->catalog->featuring($key),
                    'landing' => $landingPage
                        ? route('listings.model', VehicleLandingPages::routeParameters($landingPage['brand'], $landingPage['model']))
                        : null,
                ];
            })
            ->values()
            ->all();
    }

    public function render(): View
    {
        $selected = $this->selectedCars();

        return $this->page(view('livewire.pages.compare-page', [
            'cars' => $this->catalog->cars(),
            'comparisonCount' => $this->catalog->comparisons()->count(),
            'selected' => $selected,
            'directMatches' => count($selected) === 2
                ? $this->catalog->featuring($selected[0]['key'], $selected[1]['key'])
                : collect(),
            'popular' => $this->catalog->popular(),
            'segments' => $this->catalog->bySegment(),
        ]));
    }
}
