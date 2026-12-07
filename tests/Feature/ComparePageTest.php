<?php

namespace Tests\Feature;

use App\Livewire\Pages\ComparePage;
use App\Models\BlogPost;
use App\Support\Comparisons\ModelComparisonCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ComparePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_names_are_normalised_to_model_families(): void
    {
        $this->assertSame(
            ['volkswagen-golf' => 'Volkswagen Golf', 'audi-a3' => 'Audi A3'],
            ModelComparisonCatalog::carsFromTitle('Golf 7 ili Audi A3: šta je pametnija kupovina u Srbiji'),
        );
        $this->assertSame(
            ['bmw-x3' => 'BMW X3', 'audi-q5' => 'Audi Q5', 'audi-q3' => 'Audi Q3'],
            ModelComparisonCatalog::carsFromTitle('BMW X3, Audi Q5 ili Audi Q3: koji premium SUV ima najviše smisla'),
        );
        $this->assertSame(
            ['audi-a4' => 'Audi A4', 'bmw-320d' => 'BMW 320d'],
            ModelComparisonCatalog::carsFromTitle('Audi A4 B8 2.0 TDI ili BMW 320d F30: detaljna analiza'),
        );
        $this->assertSame(
            ['mercedes-benz-c-klasa' => 'Mercedes-Benz C klasa', 'volvo-s60' => 'Volvo S60'],
            ModelComparisonCatalog::carsFromTitle('Mercedes-Benz C 220 d ili Volvo S60: premium limuzina'),
        );
        $this->assertSame(
            ['renault-captur' => 'Renault Captur', 'dacia-sandero' => 'Dacia Sandero', 'volkswagen-polo' => 'Volkswagen Polo'],
            ModelComparisonCatalog::carsFromTitle('Captur II TCe 90, Sandero III TCe 90 ili VW Polo 1.0 MPI: mali auto'),
        );
        $this->assertSame(
            ['mazda-3' => 'Mazda 3', 'citroen-c3' => 'Citroen C3', 'nissan-qashqai' => 'Nissan Qashqai'],
            ModelComparisonCatalog::carsFromTitle('Mazda3 BP 2.0, Citroën C3 ili Nissan Qashqai 2022-2023: test'),
        );
        $this->assertSame([], ModelComparisonCatalog::carsFromTitle('Porodični SUV polovnjaci: šta kupiti'));

        $this->assertSame('161 poređenje', ModelComparisonCatalog::countLabel(161));
        $this->assertSame('111 poređenja', ModelComparisonCatalog::countLabel(111));
        $this->assertSame('3 poređenja', ModelComparisonCatalog::countLabel(3));
    }

    public function test_compare_page_lists_comparisons_by_segment_and_is_indexable(): void
    {
        $this->comparisons();
        BlogPost::factory()->create(['title' => 'Golf 7 ili Audi A3: nacrt', 'category' => ModelComparisonCatalog::CATEGORY, 'published_at' => now()->addDay()]);

        $this->get(route('compare'))
            ->assertOk()
            ->assertSee('<title>Uporedi automobile: 3 poređenja polovnih modela | AutoIQ</title>', false)
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertSee('<link rel="canonical" href="'.route('compare').'">', false)
            ->assertSee('Popularna poređenja')
            ->assertSee('SUV i crossover')
            ->assertSee('Kompakti')
            ->assertSee('Škoda Octavia ili Volkswagen Passat')
            ->assertDontSee('Golf 7 ili Audi A3: nacrt');
    }

    public function test_selecting_two_models_shows_direct_comparison_and_model_links(): void
    {
        [$golf, $suv] = $this->comparisons();

        Livewire::test(ComparePage::class)
            ->set('first', 'audi-a3')
            ->set('second', 'volkswagen-golf')
            ->assertViewHas('directMatches', fn ($matches) => $matches->pluck('post.id')->all() === [$golf->id])
            ->assertSee('Poređenja: Audi A3')
            ->assertSee(route('listings.model', ['brandSlug' => 'volkswagen', 'modelSlug' => 'golf-7']))
            ->set('second', 'bmw-x3')
            ->assertViewHas('directMatches', fn ($matches) => $matches->isEmpty())
            ->assertSee('Još nemamo članak koji direktno poredi')
            ->call('swap')
            ->assertSet('first', 'bmw-x3')
            ->assertSet('second', 'audi-a3')
            ->call('clear')
            ->assertSet('first', '')
            ->assertSet('second', '');

        $this->get(route('compare', ['prvi' => 'audi-a3']))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('<link rel="canonical" href="'.route('compare').'">', false);
    }

    public function test_unknown_or_crafted_model_values_are_ignored(): void
    {
        $this->comparisons();

        Livewire::test(ComparePage::class)
            ->set('first', 'ne-postoji')
            ->assertSet('first', '')
            ->set('second', ['audi-a3'])
            ->assertSet('second', '');

        $this->get(route('compare', ['prvi' => ['audi-a3'], 'drugi' => 'ne-postoji']))->assertOk();
    }

    public function test_compare_page_is_linked_from_navigation_sitemap_and_comparison_posts(): void
    {
        [$golf] = $this->comparisons();
        $other = BlogPost::factory()->create(['category' => 'Pregovaranje']);

        $this->get(route('home'))->assertOk()->assertSee('href="'.route('compare').'"', false);
        $this->get(route('sitemap'))->assertOk()->assertSee('<loc>'.route('compare').'</loc>', false);
        $this->get(route('blog.show', $golf))->assertOk()->assertSee('data-compare-cta', false);
        $this->get(route('blog.show', $other))->assertOk()->assertDontSee('data-compare-cta', false);
    }

    /**
     * @return array<int, BlogPost>
     */
    private function comparisons(): array
    {
        return [
            BlogPost::factory()->create([
                'title' => 'Golf 7 ili Audi A3: šta je pametnija kupovina u Srbiji',
                'category' => ModelComparisonCatalog::CATEGORY,
                'tags' => ['Golf 7', 'Audi A3', 'kompakt'],
            ]),
            BlogPost::factory()->create([
                'title' => 'BMW X3, Audi Q5 ili Audi Q3: koji premium SUV ima najviše smisla',
                'category' => ModelComparisonCatalog::CATEGORY,
                'tags' => ['BMW X3', 'Audi Q5', 'SUV'],
            ]),
            BlogPost::factory()->create([
                'title' => 'Škoda Octavia ili Volkswagen Passat: porodični dizel koji se lakše isplati',
                'category' => ModelComparisonCatalog::CATEGORY,
                'tags' => ['Škoda Octavia', 'Volkswagen Passat', 'porodični auto'],
            ]),
        ];
    }
}
