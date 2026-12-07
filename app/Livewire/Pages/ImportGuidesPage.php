<?php

namespace App\Livewire\Pages;

use App\Models\BlogPost;
use App\Support\Seo\ImportGuides;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class ImportGuidesPage extends PageComponent
{
    /** @var array<int, array{title: string, text: string}> */
    public const STEPS = [
        ['title' => 'Provera vozila pre kapare', 'text' => 'Traži VIN pre puta i uporedi ga sa oglasom, dokumentima i opremom. Servisni zapisi, kilometraža i datumi moraju imati logičan sled, a nezavisan pregled (hladan start, dijagnostika, dizalica) dolazi pre uplate.'],
        ['title' => 'Dokumenti iz zemlje porekla', 'text' => 'Saobraćajni ili vlasnički dokument, račun ili kupoprodajni ugovor, COC i izvozna dokumentacija moraju pripadati baš tom vozilu. Ako neki dokument nedostaje ili se podaci ne poklapaju, računica staje.'],
        ['title' => 'Transport i carinjenje', 'text' => 'Dažbine zavise od porekla vozila, carinske vrednosti i dokumentacije. Pre kupovine traži pisani obračun od špeditera za konkretno vozilo, umesto procene iz oglasa ili sa foruma.'],
        ['title' => 'Homologacija i tehnički pregled', 'text' => 'Vozilo mora da prođe proveru usaglašenosti i tehnički pregled pre registracije. Kod vozila sa drugih tržišta (Koreja, Emirati, desni volan) unapred proveri da li specifikacija svetala, opreme i dokumenata to omogućava.'],
        ['title' => 'Registracija i prvi servis', 'text' => 'Ukupan trošak nije samo cena auta: dodaj transport, dažbine, homologaciju, registraciju, prvi servis i radove koje je pregled pronašao. Tek ta suma se poredi sa domaćim oglasima.'],
    ];

    protected function title(): string
    {
        return 'Uvoz automobila u Srbiju: vodiči po zemljama i koraci | AutoIQ';
    }

    protected function meta(): array
    {
        return [
            ...parent::meta(),
            'description' => 'Kako uvesti auto u Srbiju: provera VIN-a i papira, carinjenje, homologacija i registracija. Vodiči za Nemačku, Koreju, Norvešku, Italiju i druge zemlje.',
            'canonical' => route('imports'),
            'robots' => request()->query() === [] ? 'index,follow' : 'noindex,follow',
        ];
    }

    protected function jsonLd(): array
    {
        $url = route('imports');

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Uvoz automobila u Srbiju',
            'url' => $url,
            'isPartOf' => ['@type' => 'WebSite', 'name' => 'AutoIQ', 'url' => route('home')],
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => ImportGuides::featured(ImportGuides::guides())->values()->map(fn (BlogPost $post, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => ImportGuides::label($post),
                    'url' => route('blog.show', $post),
                ])->all(),
            ],
        ], [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'AutoIQ', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Uvoz automobila', 'item' => $url],
            ],
        ]];
    }

    /**
     * @return Collection<int, BlogPost>
     */
    protected function generalGuides(): Collection
    {
        return BlogPost::query()
            ->published()
            ->whereIn('slug', ImportGuides::GENERAL_GUIDES)
            ->get();
    }

    public function render(): View
    {
        $guides = ImportGuides::guides();

        return $this->page(view('livewire.pages.import-guides-page', [
            'guideCount' => $guides->count(),
            'featured' => ImportGuides::featured($guides),
            'regions' => ImportGuides::byRegion($guides),
            'generalGuides' => $this->generalGuides(),
            'steps' => self::STEPS,
        ]));
    }
}
