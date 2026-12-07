<?php

namespace App\Livewire\Pages;

use App\Livewire\Pages\Listings\IndexPage;

/** The home page and the listings directory share one searchable catalog. */
class HomePage extends IndexPage
{
    protected function title(): string
    {
        return $this->isUnfilteredCatalog()
            ? 'Polovni automobili: oglasi, procena cene i poređenje | AutoIQ'
            : parent::title();
    }

    protected function meta(): array
    {
        $meta = [...parent::meta(), 'canonical' => route('home')];

        if ($this->isUnfilteredCatalog()) {
            $meta['description'] = 'Pretraži polovne automobile u Srbiji, uporedi oglase i modele i vidi da li je cena fer uz AutoIQ procenu i analizu tržišta.';
        }

        return $meta;
    }

    private function isUnfilteredCatalog(): bool
    {
        return ! $this->modelLandingPage()
            && trim(implode(' ', array_filter([$this->brand, $this->model]))) === '';
    }

    protected function jsonLd(): array
    {
        return [[
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'AutoIQ',
            'url' => route('home'),
        ]];
    }
}
