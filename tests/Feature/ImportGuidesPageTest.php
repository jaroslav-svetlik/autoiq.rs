<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Support\Seo\ImportGuides;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportGuidesPageTest extends TestCase
{
    use RefreshDatabase;

    private const KOREA = 'uvoz-auta-iz-juzne-koreje-kada-oprema-i-cena-traze-proveru-specifikacije-puta-i-papira';

    private const GERMANY = 'uvoz-auta-iz-nemacke-kada-dobra-servisna-istorija-nije-dovoljna-bez-provere-kilometraze-i-opreme';

    private const BHUTAN = 'uvoz-auta-iz-butana-kada-udaljena-ruta-trazi-proveru-porekla-papira-i-stanja';

    private const SWEDEN_KEPT = 'uvoz-auta-iz-svedske-kada-uredan-servis-trazi-proveru-korozije-i-opreme';

    private const SWEDEN_DUPLICATE = 'uvoz-auta-iz-svedske-kada-uredna-bezbednost-trazi-proveru-zime-soli-i-porekla';

    public function test_country_keys_regions_and_count_labels(): void
    {
        $this->assertSame('juzne-koreje', ImportGuides::countryKey(self::KOREA));
        $this->assertSame('kipra', ImportGuides::countryKey('uvoz-auta-sa-kipra-kada-sunce-i-volan-ne-resavaju-papire-ni-vlagu'));
        $this->assertNull(ImportGuides::countryKey('svez-uvoz-oglas-provera-polovni-auto'));
        $this->assertSame('Nemačka i zapadna Evropa', ImportGuides::regionFor('nemacke'));
        $this->assertSame(ImportGuides::OTHER_REGION, ImportGuides::regionFor('juzne-koreje'));
        $this->assertTrue(ImportGuides::isNoindex(self::BHUTAN));
        $this->assertFalse(ImportGuides::isNoindex(self::KOREA));
        $this->assertSame('21 zemlju', ImportGuides::countriesLabel(21));
        $this->assertSame('23 zemlje', ImportGuides::countriesLabel(23));
        $this->assertSame('12 zemalja', ImportGuides::countriesLabel(12));
        $this->assertSame('50 zemalja', ImportGuides::countriesLabel(50));
    }

    public function test_hub_lists_indexable_guides_by_region(): void
    {
        $this->guides();

        $this->get(route('imports'))
            ->assertOk()
            ->assertSee('<title>Uvoz automobila u Srbiju: vodiči po zemljama i koraci | AutoIQ</title>', false)
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertSee('<link rel="canonical" href="'.route('imports').'">', false)
            ->assertSee('vodiči za 3 zemlje porekla')
            ->assertSee('Kako izgleda uvoz automobila, korak po korak')
            ->assertSee('Odakle se auti najčešće uvoze')
            ->assertSee('Nemačka i zapadna Evropa')
            ->assertSee('Skandinavija i Baltik')
            ->assertSee(route('blog.show', self::KOREA), false)
            ->assertSee(route('blog.show', self::SWEDEN_KEPT), false)
            ->assertDontSee(route('blog.show', self::SWEDEN_DUPLICATE), false)
            ->assertDontSee(route('blog.show', self::BHUTAN), false);
    }

    public function test_duplicates_redirect_and_distant_markets_are_noindex(): void
    {
        $this->guides();

        $this->get('/blog/'.self::SWEDEN_DUPLICATE)
            ->assertStatus(301)
            ->assertRedirect('/blog/'.self::SWEDEN_KEPT);

        $this->get(route('blog.show', self::BHUTAN))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('data-imports-cta', false);

        $this->get(route('blog.show', self::KOREA))
            ->assertOk()
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertSee('data-imports-cta', false);
    }

    public function test_sitemap_lists_hub_and_skips_excluded_guides(): void
    {
        $this->guides();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee('<loc>'.route('imports').'</loc>', false)
            ->assertSee('<loc>'.route('blog.show', self::KOREA).'</loc>', false)
            ->assertDontSee(self::BHUTAN, false)
            ->assertDontSee(self::SWEDEN_DUPLICATE, false);

        $this->get(route('home'))->assertOk()->assertSee('href="'.route('imports').'"', false);
    }

    private function guides(): void
    {
        foreach ([
            self::KOREA => 'Uvoz auta iz Južne Koreje: kada oprema i cena traže proveru',
            self::GERMANY => 'Uvoz auta iz Nemačke: kada dobra servisna istorija nije dovoljna',
            self::BHUTAN => 'Uvoz auta iz Butana: kada udaljena ruta traži proveru',
            self::SWEDEN_KEPT => 'Uvoz auta iz Švedske: kada uredan servis traži proveru korozije i opreme',
            self::SWEDEN_DUPLICATE => 'Uvoz auta iz Švedske: kada uredna bezbednost traži proveru zime',
        ] as $slug => $title) {
            // BlogPostObserver derives the slug from the title on create; production slugs are longer, so pin them.
            BlogPost::factory()->create(['title' => $title, 'category' => 'Analiza tržišta'])
                ->forceFill(['slug' => $slug])
                ->saveQuietly();
        }
    }
}
