<div>
    <section class="catalog-hero blog-hero">
        <img class="hero-image" src="{{ asset('images/alpine-drive.webp') }}" alt="" fetchpriority="high" width="2172" height="724">
        <div class="container-frame hero-content">
            <div class="hero-copy">
                <nav aria-label="Putanja" class="text-xs text-muted mb-3"><a href="{{ route('home') }}" wire:navigate>Početna</a><span class="mx-2">›</span><span class="text-ink">Uporedi automobile</span></nav>
                <h1>Uporedi automobile</h1>
                <p class="hero-intro">Izaberi dva modela i pročitaj AutoIQ poređenje: motori i menjači, troškovi održavanja, prostor i šta proveriti pre kupovine polovnjaka. Trenutno {{ \App\Support\Comparisons\ModelComparisonCatalog::countLabel($comparisonCount) }} za {{ count($cars) }} modela.</p>
            </div>
        </div>
    </section>

    <div class="container-frame space-y-8 pb-10">
        <div class="panel p-5 sm:p-6" id="izbor" data-compare-picker>
            <h2 class="font-display text-xl font-bold text-ink">Izaberi modele</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-[1fr_auto_1fr] md:items-end">
                <label class="grid gap-2 text-sm font-semibold text-ink">Prvi model
                    <x-select wire:model.live="first" aria-label="Prvi model"><option value="">Izaberi model</option>@foreach($cars as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</x-select>
                </label>
                <button type="button" wire:click="swap" class="btn-secondary" aria-label="Zameni modele">⇄</button>
                <label class="grid gap-2 text-sm font-semibold text-ink">Drugi model
                    <x-select wire:model.live="second" aria-label="Drugi model"><option value="">Izaberi model</option>@foreach($cars as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</x-select>
                </label>
            </div>
            <span wire:loading.delay class="mt-3 block text-xs text-brand" role="status">Tražim poređenja…</span>
        </div>

        @if(count($selected))
            <section aria-labelledby="rezultat-naslov" class="space-y-5" id="rezultat">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <h2 id="rezultat-naslov" class="section-title">{{ collect($selected)->pluck('label')->implode(' ili ') }}</h2>
                    <button type="button" wire:click="clear" class="btn-ghost">Poništi izbor</button>
                </div>

                @if(count($selected) === 2)
                    @if($directMatches->isNotEmpty())
                        <div class="grid gap-6 lg:grid-cols-3">@foreach($directMatches as $comparison)<x-blog-post-card :post="$comparison['post']" compact wire:key="match-{{ $comparison['post']->id }}" />@endforeach</div>
                    @else
                        <div class="panel p-6 text-sm leading-7 text-muted">Još nemamo članak koji direktno poredi ova dva modela. Ispod su poređenja u kojima se pojavljuje svaki od njih.</div>
                    @endif
                @endif

                <div class="grid gap-6 {{ count($selected) === 2 ? 'md:grid-cols-2' : '' }}">
                    @foreach($selected as $car)
                        <div class="panel p-6" wire:key="car-{{ $car['key'] }}">
                            <h3 class="font-display text-lg font-bold text-ink">Poređenja: {{ $car['label'] }}</h3>
                            <ul class="mt-3 grid gap-2 text-sm">
                                @foreach($car['comparisons'] as $comparison)
                                    <li><a href="{{ route('blog.show', $comparison['post']) }}" wire:navigate class="text-brand hover:underline">{{ $comparison['label'] }}</a></li>
                                @endforeach
                            </ul>
                            @if($car['landing'])
                                <a href="{{ $car['landing'] }}" wire:navigate class="btn-secondary mt-5 inline-flex">Polovni {{ $car['label'] }}: oglasi i provera<x-icon name="arrow" /></a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($popular->isNotEmpty())
            <section aria-labelledby="popularna-poredjenja" class="space-y-5">
                <div>
                    <div class="data-kicker">Najtraženiji modeli</div>
                    <h2 id="popularna-poredjenja" class="section-title mt-2">Popularna poređenja</h2>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">@foreach($popular as $comparison)<x-blog-post-card :post="$comparison['post']" compact wire:key="popular-{{ $comparison['post']->id }}" />@endforeach</div>
            </section>
        @endif

        <section aria-labelledby="sva-poredjenja" class="space-y-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="data-kicker">Po vrsti vozila</div>
                    <h2 id="sva-poredjenja" class="section-title mt-2">Sva poređenja</h2>
                </div>
                <a href="{{ route('blog.index', ['tema' => \App\Support\Comparisons\ModelComparisonCatalog::CATEGORY]) }}" wire:navigate class="btn-secondary">Poređenja na blogu</a>
            </div>
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach($segments as $segment => $comparisons)
                    <div class="panel p-6" wire:key="segment-{{ \Illuminate\Support\Str::slug($segment) }}">
                        <h3 class="font-display text-lg font-bold text-ink">{{ $segment }} <span class="text-sm font-normal text-muted">({{ $comparisons->count() }})</span></h3>
                        <ul class="mt-3 grid gap-2 text-sm">
                            @foreach($comparisons as $comparison)
                                <li><a href="{{ route('blog.show', $comparison['post']) }}" wire:navigate class="text-ink hover:text-brand hover:underline">{{ $comparison['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
