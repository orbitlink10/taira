@php
    $categoryOrder = ['wireless-devices', 'structured-cabling', 'fibre-optic-solutions', 'security-surveillance', 'pbx-ip-telephony'];
    $menuCategories = \App\Models\Category::with('subCategories')->get()->sortBy(fn ($category) => array_search($category->slug, $categoryOrder) === false ? 99 : array_search($category->slug, $categoryOrder));
    $brandOrder = ['tenda', 'ubiquiti', 'mikrotik', 'tp-link', 'd-link', 'dahua', 'netlink', 'panasonic', 'huawei', 'vsol', 'mercusys', 'zkteco'];
    $menuBrands = \App\Models\Brand::where('is_active', true)->get()->sortBy(fn ($brand) => array_search($brand->slug, $brandOrder) === false ? 99 : array_search($brand->slug, $brandOrder));
    $cartCount = count(session('cart', []));
@endphp
<header class="taira-header">
    <div class="taira-header-inner">
        <button class="taira-menu-toggle" type="button" aria-controls="taira-navigation" aria-expanded="false" aria-label="Open menu"><i class="fas fa-bars" aria-hidden="true"></i></button>
        <a href="{{ url('/') }}" class="taira-logo" aria-label="Taira home">Taira<span>NETWORKING SOLUTIONS</span></a>
        <nav id="taira-navigation" class="taira-navigation" aria-label="Main navigation">
            <ul>
                <li><a href="{{ route('brands.index') }}">Our Brands</a><button class="taira-submenu-toggle" aria-label="Show brands" aria-expanded="false">⌄</button>
                    <ul>@foreach($menuBrands as $brand)<li><a href="{{ route('brand.show', $brand->slug) }}">{{ $brand->name }}</a></li>@endforeach</ul>
                </li>
                @foreach($menuCategories as $category)
                <li><a href="{{ route('view_product_category', $category->slug) }}">{{ ['security-surveillance' => 'Security Cameras', 'pbx-ip-telephony' => 'PBX + Phones'][$category->slug] ?? $category->name }}</a>
                    @if($category->subCategories->isNotEmpty())
                    <button class="taira-submenu-toggle" aria-label="Show {{ $category->name }}" aria-expanded="false">⌄</button>
                    <ul>@foreach($category->subCategories->sortBy('id') as $subcategory)<li><a href="{{ route('view_product_sub_category', [$category->slug, $subcategory->slug]) }}">{{ $subcategory->name }}</a></li>@endforeach</ul>
                    @endif
                </li>
                @endforeach
            </ul>
        </nav>
        <div class="taira-header-actions">
            <button type="button" class="taira-search-toggle" aria-controls="taira-search" aria-expanded="false" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i></button>
            <a href="{{ route('account.dashboard') }}" aria-label="My account"><i class="far fa-user" aria-hidden="true"></i></a>
            <a class="taira-cart" href="{{ route('cart.view') }}" aria-label="Shopping cart, {{ $cartCount }} items"><i class="fas fa-shopping-bag" aria-hidden="true"></i><span>{{ $cartCount }}</span></a>
        </div>
    </div>
    <form id="taira-search" class="taira-search-panel" action="{{ route('product') }}" method="get" hidden>
        <label for="taira-query">What are you looking for?</label>
        <div><input id="taira-query" type="search" name="q" value="{{ request('q') }}" placeholder="Search products, model or brand…" required><button type="submit" aria-label="Search products"><i class="fas fa-search" aria-hidden="true"></i></button></div>
    </form>
</header>
