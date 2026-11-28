@extends('theme.lucare.layouts.main')
@section('title', 'Networking Tools & Accessories - Taira Kenya')
@section('meta_description', 'Shop networking equipment at Taira Kenya. Explore Ubiquiti, MikroTik, TP-Link and D-Link routers, access points, switches and fibre optic solutions.')
@section('main')
<div class="taira-home">
    <h1 class="visually-hidden">Taira networking equipment in Kenya</h1>
    @foreach($storeSections as $section)
    <section class="taira-brand-section" aria-labelledby="heading-{{ $section['slug'] }}">
        <a class="taira-brand-banner" href="{{ route('brand.show', $section['slug']) }}"><img src="{{ asset('lucare/assets/imgs/taira/'.$section['banner']) }}" alt="Explore {{ $section['name'] }} networking equipment" width="1920" height="500" @if(!$loop->first) loading="lazy" @else fetchpriority="high" @endif></a>
        <div class="container taira-brand-products">
            <h2 id="heading-{{ $section['slug'] }}">{{ $section['name'] }}</h2>
            <div class="taira-product-grid">
                @forelse($section['products'] as $product)
                    @include('theme.lucare.layouts.catalog-card', ['product' => $product])
                @empty
                    <p class="taira-empty">Our {{ $section['name'] }} range is being updated. <a href="{{ route('product') }}">Browse all products</a>.</p>
                @endforelse
            </div>
        </div>
    </section>
    @endforeach
    <section class="container taira-videos"><h2>Mikrotik Videos</h2><div class="taira-video-grid">
        @foreach(['Zrzq_zPWoQ4', 'NSiljceTi0o', 'EH-62VSuHZc', 'BgL1LR4ODB8'] as $video)
        <iframe src="https://www.youtube-nocookie.com/embed/{{ $video }}" title="MikroTik networking video {{ $loop->iteration }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        @endforeach
    </div></section>
    <section class="container taira-about"><h2>About Taira</h2><p>Taira supplies networking equipment for homes, businesses, network installers and Internet service providers in Kenya. Explore routers, network switches, wireless access points, fibre optic equipment and surveillance systems from Ubiquiti, MikroTik, TP-Link, D-Link and other leading brands.</p><p>Find the equipment you need to build, maintain and expand your network. Browse our catalogue or contact our team for help choosing the right networking solution.</p></section>
</div>
@endsection
