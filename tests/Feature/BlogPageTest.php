<?php

namespace Tests\Feature;

use App\Livewire\Pages\Blog\IndexPage;
use App\Models\BlogPost;
use App\Support\Seo\VehicleLandingPages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BlogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_displays_featured_article_and_latest_posts(): void
    {
        $featured = BlogPost::factory()->featured()->create([
            'title' => 'Kako da kupiš bolji polovnjak',
            'category' => 'Kupovina polovnjaka',
            'published_at' => now()->subDays(3),
        ]);

        $latest = BlogPost::factory()->create([
            'title' => 'Najvažniji signali kada cena pada',
            'category' => 'Pregovaranje',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('AutoIQ Blog')
            ->assertSee($featured->title)
            ->assertSee($latest->title);
    }

    public function test_blog_search_filters_published_articles_and_can_be_cleared(): void
    {
        $match = BlogPost::factory()->create(['title' => 'Pregled BMW motora', 'excerpt' => 'Održavanje motora.']);
        $other = BlogPost::factory()->create(['title' => 'Vodič za gume', 'excerpt' => 'Zimska oprema.']);
        BlogPost::factory()->create(['title' => 'BMW nacrt', 'published_at' => null]);

        Livewire::test(IndexPage::class)
            ->set('search', 'BMW')->assertSee($match->title)->assertDontSee($other->title)
            ->assertDontSee('BMW nacrt')
            ->set('search', 'nepostojecipojam')->assertSee('Nema članaka za ovu pretragu')
            ->call('clearSearch')->assertSee($match->title)->assertSee($other->title);
    }

    public function test_google_tag_is_not_rendered_outside_production(): void
    {
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('G-1TMX1CMMRS', false);
    }

    public function test_blog_index_can_filter_posts_by_category(): void
    {
        $matching = BlogPost::factory()->create([
            'title' => 'Kako čitati tržišni prosek',
            'category' => 'Analiza tržišta',
            'published_at' => now()->subDays(2),
        ]);

        $other = BlogPost::factory()->create([
            'title' => 'Kako pregovarati sa prodavcem',
            'category' => 'Pregovaranje',
            'published_at' => now()->subDays(2),
        ]);

        $this->get(route('blog.index', ['tema' => 'Analiza tržišta']))
            ->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee($other->title);
    }

    public function test_blog_show_page_renders_article_content_and_related_posts(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Dizel ili benzin za gradsku vožnju',
            'category' => 'Troškovi i održavanje',
            'content' => "Prvi pasus o gradskoj vožnji.\n\nDrugi pasus o troškovima i održavanju.",
            'highlights' => ['Gledaj kilometražu i režim vožnje.'],
            'tags' => ['dizel', 'benzin'],
            'published_at' => now()->subDays(2),
        ]);

        $related = BlogPost::factory()->create([
            'title' => 'Koliko vredi niža potrošnja na otvorenom putu',
            'category' => 'Troškovi i održavanje',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Ključne poruke')
            ->assertSee('Gledaj kilometražu i režim vožnje.')
            ->assertSee($related->title)
            ->assertSee('property="og:image" content="'.url($post->coverImageUrl(absolute: true)).'"', false)
            ->assertSee('"dateModified"', false)
            ->assertSee('"BreadcrumbList"', false)
            ->assertSee('aspect-[16/9]', false)
            ->assertSee('object-contain', false);
    }

    public function test_blog_show_page_renders_contextual_links_market_ctas_and_article_topics(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Golf 7 dizel automatik: kako proveriti realnu cenu',
            'category' => 'Poređenje modela',
            'content' => "Prvi pasus o Golfu.\n\nDrugi pasus o ceni.\n\nTreći pasus o menjaču.",
            'tags' => ['Golf 7', 'Volkswagen', 'dizel', 'automatik'],
            'published_at' => now()->subDays(2),
        ]);

        $related = BlogPost::factory()->create([
            'title' => 'Audi A3 ili Golf 7: šta je pametnija kupovina',
            'category' => 'Poređenje modela',
            'tags' => ['Golf 7', 'Audi A3'],
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('blog.show', $post));

        $response
            ->assertOk()
            ->assertSee('Povezani vodiči')
            ->assertSee($related->title)
            ->assertSee(route('blog.show', $related), false)
            ->assertSee('Pretraga oglasa')
            ->assertSee('Pogledaj Volkswagen Golf 7 oglase')
            ->assertSee(route('listings.model', VehicleLandingPages::routeParameters('Volkswagen', 'Golf 7')), false)
            ->assertDontSee('brand=Volkswagen', false)
            ->assertDontSee('model=Golf%207', false)
            ->assertDontSee('sort=best', false)
            ->assertSee('Otvori celu temu')
            ->assertSee('"about"', false)
            ->assertSee('"mentions"', false)
            ->assertSee('"isPartOf"', false);
    }

    public function test_blog_show_page_renders_headings_and_faq_schema_from_structured_content(): void
    {
        $hub = BlogPost::factory()->create([
            'title' => 'Kako proveriti polovan auto pre kupovine',
            'slug' => 'kako-proveriti-polovan-auto-pre-kupovine',
            'category' => 'Provera vozila',
            'tags' => ['provera vozila', 'majstor'],
            'published_at' => now()->subDays(2),
        ]);

        $post = BlogPost::factory()->create([
            'title' => 'Pregled kod majstora pre kupovine',
            'category' => 'Provera vozila',
            'tags' => ['provera vozila', 'majstor'],
            'content' => "Prvi pasus uvoda.\n\n## Provera dokumentacije\n\nDrugi pasus sa detaljima.\n\nFAQ: Da li dati kaparu pre pregleda?\nNe pre pregleda kod majstora i provere dokumentacije.",
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('<h2 id="provera-dokumentacije" data-article-section>Provera dokumentacije</h2>', false)
            ->assertSee('Da li dati kaparu pre pregleda?')
            ->assertSee('"@type": "FAQPage"', false)
            ->assertSee('"@type": "Question"', false)
            ->assertSee('Glavni vodiči')
            ->assertSee($hub->title);
    }

    public function test_blog_show_page_applies_search_console_meta_overrides(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Automatski menjač kod polovnjaka: šta proveriti pre probne vožnje',
            'slug' => 'automatski-menjac-kod-polovnjaka-sta-proveriti-pre-probne-voznje',
            'meta_title' => 'Stari SEO naslov',
            'meta_description' => 'Stari meta opis koji ne gađa nameru dovoljno precizno.',
            'content' => "Prvi pasus o automaticima.\n\nDrugi pasus o probnoj vožnji.",
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('<title>Kako proveriti automatski menjač pre kupovine (DSG, CVT) | AutoIQ</title>', false)
            ->assertSee('Provera automatskog menjača na probnoj vožnji', false)
            ->assertSee('Kako proveriti automatski menjač na probnoj vožnji')
            ->assertSee('kašnjenje D/R');
    }

    public function test_home_page_links_to_blog_and_sitemap_includes_articles(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Kako uporediti oglase istog modela',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Niste sigurni koji automobil je pravi za vas?')
            ->assertSee('Posetite naš blog')
            ->assertSee(route('blog.index'), false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
            ->assertSee(route('blog.index'))
            ->assertSee(route('contact'))
            ->assertSee(route('blog.show', $post))
            ->assertSee('<lastmod>'.$post->updated_at->toAtomString().'</lastmod>', false)
            ->assertHeaderMissing('Set-Cookie');
    }

    public function test_priority_guides_are_visible_on_blog_index(): void
    {
        $priority = BlogPost::factory()->create([
            'title' => 'Golf 7 ili Audi A3: šta je pametnija kupovina u Srbiji',
            'slug' => 'golf-7-ili-audi-a3-sta-je-pametnija-kupovina-u-srbiji',
            'published_at' => now()->subDay(),
        ]);

        BlogPost::factory()->create([
            'title' => 'Običan najnoviji tekst',
            'slug' => 'obican-najnoviji-tekst',
            'published_at' => now(),
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Kreni od vodiča koji olakšavaju izbor')
            ->assertDontSee('Najtraženiji vodiči')
            ->assertDontSee('Google signal')
            ->assertSee($priority->title);
    }

    public function test_single_line_faq_is_split_into_question_and_answer(): void
    {
        $post = new BlogPost([
            'content' => "Uvod.\n\nFAQ: Da li je Golf 7 bolji od Audi A3? Golf 7 je često racionalniji izbor.\n\nFAQ: Šta proveriti?\nDPF i EGR.",
        ]);

        $this->assertSame([
            ['question' => 'Da li je Golf 7 bolji od Audi A3?', 'answer' => 'Golf 7 je često racionalniji izbor.'],
            ['question' => 'Šta proveriti?', 'answer' => 'DPF i EGR.'],
        ], $post->faqItems()->all());
    }

    public function test_robots_txt_points_to_sitemap(): void
    {
        $this->assertStringContainsString(
            'Sitemap: https://autoiq.rs/sitemap.xml',
            file_get_contents(public_path('robots.txt')),
        );
    }
}
