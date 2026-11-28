<article class="taira-product">
    <div class="taira-product-image">
        <a href="{{ route('product_details', $product->slug) }}"><img src="{{ $product->image_src }}" alt="{{ $product->image_alt }}" loading="lazy" width="300" height="300"></a>
        @if($product->stock_status === 'out_of_stock')<span class="taira-stock-badge">Out Of Stock</span>@endif
        @if($product->is_in_stock)
        <form class="taira-quick-cart" method="post" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1"><button type="submit">Add to cart</button></form>
        @endif
    </div>
    <h3><a href="{{ route('product_details', $product->slug) }}">{{ $product->name }}</a></h3>
    @if($product->has_price)<p class="taira-product-price">KSh {{ number_format($product->price) }}</p>@else<a class="taira-price-enquiry" href="{{ route('product_details', $product->slug) }}">View product</a>@endif
</article>
