@php
    $blocks = $blogPost->contentBlocks();
    $paragraphCount = 0;
    $shownContextualLinks = false;
    $usedIds = [];
    $sectionIds = [];
    foreach ($blocks as $index => $block) {
        if ($block['type'] === 'heading' && ($block['level'] ?? 2) !== 3) {
            $id = \Illuminate\Support\Str::slug($block['text']) ?: 'poglavlje-'.$index;
            $id = isset($usedIds[$id]) ? $id.'-'.$index : $id;
            $usedIds[$id] = true;
            $sectionIds[$index] = $id;
        }
    }
    $faqCount = collect($blocks)->where('type', 'faq')->count();
@endphp

<div class="article-page" x-data="articleReader">
    <div class="article-progress" aria-hidden="true"><i x-bind:style="progressStyle"></i></div>

    <header class="article-hero">
        <nav class="article-crumbs" aria-label="Putanja">
            <a href="{{ route('blog.index') }}" wire:navigate>Blog</a>
            @if($blogPost->category)
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index', ['tema' => $blogPost->category]) }}" wire:navigate class="article-cat">{{ $blogPost->category }}</a>
            @endif
            <span aria-hidden="true">/</span>
            <span>{{ optional($blogPost->published_at)->format('d.m.Y') }}</span>
        </nav>

        <h1 class="article-title">{{ $blogPost->title }}</h1>
        <p class="article-lead">{{ $blogPost->excerptText() }}</p>

        <div class="article-meta">
            <div class="article-author">
                <span class="article-avatar" aria-hidden="true">AQ</span>
                <div><b>{{ $blogPost->author_name }}</b><small>Tržište i kupovina</small></div>
            </div>
            <div class="article-meta-item">Čitanje<b>{{ $blogPost->readingTimeLabel() }}</b></div>
            @if($blogPost->updated_at)
                <div class="article-meta-item">Ažurirano<b>{{ $blogPost->updated_at->format('d.m.Y') }}</b></div>
            @endif
            @if(!empty($blogPost->tags))
                <div class="article-tags">
                    @foreach($blogPost->tags as $tag)
                        <span>{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        @if($searchIntentBrief)
            <div class="article-brief">
                <div class="article-brief-head">
                    <div class="data-kicker">{{ $searchIntentBrief['label'] }}</div>
                    <h2>{{ $searchIntentBrief['heading'] }}</h2>
                </div>
                @foreach($searchIntentBrief['items'] as $item)
                    <div class="article-brief-item">{{ $item }}</div>
                @endforeach
            </div>
        @endif
    </header>

    <figure class="article-cover aspect-[16/9]">
        <img
            src="{{ $blogPost->coverImageUrl() }}"
            alt="{{ $blogPost->cover_image_alt ?: $blogPost->title }}"
            class="h-full w-full object-contain"
            fetchpriority="high"
        >
    </figure>

    <div class="article-layout">
        @if(count($sectionIds) >= 2)
            <nav class="article-toc" aria-label="Sadržaj članka">
                <h2>Sadržaj</h2>
                <ol>
                    @foreach($sectionIds as $index => $id)
                        <li><a href="#{{ $id }}">{{ $blocks[$index]['text'] }}</a></li>
                    @endforeach
                    @if($faqCount)
                        <li><a href="#cesta-pitanja">Česta pitanja</a></li>
                    @endif
                </ol>
            </nav>
        @endif

        <article class="article-prose" x-ref="prose">
            @php($faqOpened = false)
            @foreach($blocks as $index => $block)
                @if($block['type'] === 'heading')
                    @if(($block['level'] ?? 2) === 3)
                        <h3>{{ $block['text'] }}</h3>
                    @else
                        <h2 id="{{ $sectionIds[$index] }}" data-article-section>{{ $block['text'] }}</h2>
                    @endif
                @elseif($block['type'] === 'faq')
                    @if(!$faqOpened)
                        @php($faqOpened = true)
                        <p class="article-faq-title" id="cesta-pitanja" data-article-section>Česta pitanja</p>
                    @endif
                    <details class="article-faq">
                        <summary>{{ $block['question'] }}<i aria-hidden="true"></i></summary>
                        <p>{{ $block['answer'] }}</p>
                    </details>
                @else
                    @php($paragraphCount++)
                    <p>{{ $block['text'] }}</p>
                @endif

                @if(!$shownContextualLinks && $paragraphCount >= 2 && $contextualLinks->isNotEmpty())
                    @php($shownContextualLinks = true)
                    <nav id="povezani-vodici" aria-labelledby="related-guides-title" class="article-guides">
                        <h2 id="related-guides-title" class="article-guides-title"><x-icon name="book" />Povezani vodiči</h2>
                        <ul class="article-guides-list">
                            @foreach($contextualLinks as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" wire:navigate class="article-guide-link">
                                        <span>{{ $link['title'] }}</span>
                                        <x-icon name="arrow" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
            @endforeach
        </article>

        <aside class="article-aside">
            @if(!empty($blogPost->highlights))
                <div class="article-card">
                    <div class="data-kicker">Ključne poruke</div>
                    <ol class="article-keys">
                        @foreach($blogPost->highlights as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <div class="article-card article-market">
                <div class="data-kicker">Pretraga oglasa</div>
                <h2>Pređi iz čitanja u proveru tržišta</h2>
                <p>Ovi linkovi vode na povezane AutoIQ filtere kako bi tekst odmah mogao da se proveri kroz aktuelne oglase.</p>
                @if($marketLinks->isNotEmpty())
                    <div class="article-market-links">
                        @foreach($marketLinks as $index => $link)
                            <a href="{{ $link['url'] }}" wire:navigate class="{{ $index === 0 ? 'btn-primary' : 'btn-secondary' }} w-full" title="{{ $link['description'] }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="article-market-links">
                        <a href="{{ route('listings.index') }}" wire:navigate class="btn-primary w-full">Pregledaj oglase</a>
                        <a href="{{ route('home') }}" wire:navigate class="btn-secondary w-full">Nazad na početnu</a>
                    </div>
                @endif
            </div>

            @if(\App\Support\Seo\ImportGuides::isCountryGuide($blogPost->slug) || in_array($blogPost->slug, \App\Support\Seo\ImportGuides::GENERAL_GUIDES, true))
                <div class="article-card" data-imports-cta>
                    <div class="data-kicker">Uvoz automobila</div>
                    <h2>Koraci uvoza i druge zemlje</h2>
                    <p>Postupak od provere VIN-a do registracije i vodiči za uvoz iz drugih zemalja na jednom mestu.</p>
                    <a href="{{ route('imports') }}" wire:navigate class="btn-secondary mt-4 w-full">Svi vodiči za uvoz</a>
                </div>
            @endif

            @if($blogPost->category === \App\Support\Comparisons\ModelComparisonCatalog::CATEGORY)
                <div class="article-card" data-compare-cta>
                    <div class="data-kicker">Uporedi automobile</div>
                    <h2>Poredi druge modele</h2>
                    <p>Izaberi dva modela i pronađi AutoIQ poređenje za njih.</p>
                    <a href="{{ route('compare') }}" wire:navigate class="btn-secondary mt-4 w-full">Uporedi automobile</a>
                </div>
            @endif

            @if($topicHubPosts->isNotEmpty())
                <div class="article-card">
                    <div class="data-kicker">Glavni vodiči</div>
                    <h2>Poveži ovaj izbor sa širom računicom</h2>
                    <div class="article-hubs">
                        @foreach($topicHubPosts as $post)
                            <a href="{{ route('blog.show', $post) }}" wire:navigate>
                                <small>{{ $post->category }}</small>
                                <span>{{ $post->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($blogPost->category)
                <a href="{{ route('blog.index', ['tema' => $blogPost->category]) }}" wire:navigate class="article-card article-topic">
                    <div class="data-kicker">Tema</div>
                    <h2>{{ $blogPost->category }}</h2>
                    <span class="article-topic-link">Otvori celu temu<x-icon name="arrow" /></span>
                </a>
            @endif
        </aside>
    </div>

    <section class="article-more">
        <div class="article-more-head">
            <div>
                <div class="data-kicker">Povezani članci</div>
                <h2 class="section-title mt-3">Nastavi dalje kroz AutoIQ Blog</h2>
            </div>
            <a href="{{ route('blog.index') }}" wire:navigate class="btn-secondary">Svi članci<x-icon name="arrow" /></a>
        </div>

        @if($relatedPosts->isNotEmpty())
            <div class="blog-card-grid">
                @foreach($relatedPosts as $post)
                    <x-blog-post-card :post="$post" compact />
                @endforeach
            </div>
        @else
            <div class="panel p-8 text-muted">Kako novi tekstovi budu objavljivani, ovde će se pojavljivati naredni vodiči i analize.</div>
        @endif
    </section>
</div>
