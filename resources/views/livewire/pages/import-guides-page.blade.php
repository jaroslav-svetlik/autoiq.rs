<div>
    <section class="catalog-hero blog-hero">
        <img class="hero-image" src="{{ asset('images/alpine-drive.webp') }}" alt="" fetchpriority="high" width="2172" height="724">
        <div class="container-frame hero-content">
            <div class="hero-copy">
                <nav aria-label="Putanja" class="text-xs text-muted mb-3"><a href="{{ route('home') }}" wire:navigate>Početna</a><span class="mx-2">›</span><span class="text-ink">Uvoz automobila</span></nav>
                <h1>Uvoz automobila u Srbiju</h1>
                <p class="hero-intro">Koraci uvoza od provere VIN-a do registracije i vodiči za {{ \App\Support\Seo\ImportGuides::countriesLabel($guideCount) }} porekla: šta proveriti kod auta iz Nemačke, Koreje, Norveške, Italije i drugih tržišta pre nego što pošalješ kaparu.</p>
            </div>
        </div>
    </section>

    <div class="container-frame space-y-10 pb-10">
        <section aria-labelledby="koraci-uvoza" class="panel p-6 sm:p-8">
            <div class="data-kicker">Postupak</div>
            <h2 id="koraci-uvoza" class="section-title mt-2">Kako izgleda uvoz automobila, korak po korak</h2>
            <ol class="mt-6 grid gap-5 md:grid-cols-2">
                @foreach($steps as $index => $step)
                    <li class="panel-soft p-5">
                        <h3 class="font-display text-lg font-bold text-ink">{{ $index + 1 }}. {{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
            <p class="mt-6 text-sm leading-7 text-muted">Iznosi dažbina i taksi menjaju se i zavise od konkretnog vozila, zato ih AutoIQ ne procenjuje unapred. Pre kupovine traži aktuelan obračun od špeditera ili carinske službe.</p>
        </section>

        @if($featured->isNotEmpty())
            <section aria-labelledby="najcitaniji-vodici" class="space-y-5">
                <div>
                    <div class="data-kicker">Najčitaniji vodiči</div>
                    <h2 id="najcitaniji-vodici" class="section-title mt-2">Odakle se auti najčešće uvoze</h2>
                </div>
                <div class="grid gap-6 lg:grid-cols-4 sm:grid-cols-2">@foreach($featured as $post)<x-blog-post-card :post="$post" compact wire:key="featured-{{ $post->id }}" />@endforeach</div>
            </section>
        @endif

        <section aria-labelledby="vodici-po-zemljama" class="space-y-5">
            <div>
                <div class="data-kicker">Po regionima</div>
                <h2 id="vodici-po-zemljama" class="section-title mt-2">Vodiči za uvoz po zemljama</h2>
            </div>
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach($regions as $region => $posts)
                    <div class="panel p-6" wire:key="region-{{ \Illuminate\Support\Str::slug($region) }}">
                        <h3 class="font-display text-lg font-bold text-ink">{{ $region }}</h3>
                        <ul class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                            @foreach($posts as $post)
                                <li><a href="{{ route('blog.show', $post) }}" wire:navigate class="text-ink hover:text-brand hover:underline">{{ \App\Support\Seo\ImportGuides::label($post) }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        @if($generalGuides->isNotEmpty())
            <section aria-labelledby="pre-kupovine" class="space-y-5">
                <div>
                    <div class="data-kicker">Pre kupovine</div>
                    <h2 id="pre-kupovine" class="section-title mt-2">Uvezen auto iz oglasa u Srbiji</h2>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">@foreach($generalGuides as $post)<x-blog-post-card :post="$post" compact wire:key="general-{{ $post->id }}" />@endforeach</div>
            </section>
        @endif
    </div>
</div>
