</main>
<footer class="taira-footer">
    <div class="container taira-footer-grid">
        <div><h2>Get in touch</h2><a href="{{ url('/') }}" class="taira-logo">Taira<span>NETWORKING SOLUTIONS</span></a>
            @foreach(['contact_phone' => 'fas fa-phone-alt', 'contact_email' => 'far fa-envelope', 'address' => 'fas fa-map-marker-alt'] as $key => $icon)
                @php($value = get_option($key))
                @if($value && $value !== $key)<p><i class="{{ $icon }}" aria-hidden="true"></i> @if($key === 'contact_email')<a href="mailto:{{ $value }}">{{ $value }}</a>@elseif($key === 'contact_phone')<a href="tel:{{ preg_replace('/[^+0-9]/', '', $value) }}">{{ $value }}</a>@else{{ $value }}@endif</p>@endif
            @endforeach
            <a href="{{ route('contacts') }}">Contact Taira</a>
        </div>
        <div><h2>Shop</h2><ul>
            @foreach(['range-extenders' => 'Range Extenders', 'routers' => 'Routers', 'wireless-access-points' => 'Wireless Access Points', 'network-switches' => 'Network Switches'] as $slug => $name)<li><a href="{{ route('view_product_sub_category', ['wireless-devices', $slug]) }}">{{ $name }}</a></li>@endforeach
            <li><a href="{{ route('view_product_category', 'fibre-optic-solutions') }}">Fibre Optic Solutions</a></li>
        </ul></div>
        <div><h2>Our Company</h2><ul><li><a href="{{ route('about_us') }}">About Us</a></li><li><a href="{{ route('brands.index') }}">Our Brands</a></li><li><a href="{{ route('blogs') }}">Blog</a></li></ul></div>
        <div><h2>Account Info</h2><ul><li><a href="{{ route('account.dashboard') }}">My Account</a></li><li><a href="{{ url('terms-conditions') }}">Terms And Conditions</a></li><li><a href="{{ url('delivery-information') }}">Delivery Policy</a></li><li><a href="{{ url('returns-refunds') }}">Returns And Refunds Policy</a></li><li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li></ul></div>
    </div>
    <div class="taira-copyright">© {{ date('Y') }} Taira. All rights reserved.</div>
</footer>
<nav class="taira-mobile-dock" aria-label="Quick navigation"><a href="{{ route('product') }}"><i class="fas fa-th-large" aria-hidden="true"></i>Shop</a><a href="{{ route('account.dashboard') }}"><i class="far fa-user" aria-hidden="true"></i>Account</a><button type="button" class="taira-search-toggle"><i class="fas fa-search" aria-hidden="true"></i>Search</button></nav>
