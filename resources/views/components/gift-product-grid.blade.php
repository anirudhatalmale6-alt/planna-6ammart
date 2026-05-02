@props(['products', 'selectedProductId' => null])
<div class="row">
    @foreach($products as $product)
        <div class="col-md-4 mb-3">
            <label class="card h-100 product-select-card {{ $selectedProductId == $product->id ? 'border-primary' : '' }}" style="cursor:pointer;">
                <input type="radio" name="gift_product_id" value="{{ $product->id }}" class="d-none" {{ $selectedProductId == $product->id ? 'checked' : '' }}>
                <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/no-image.png') }}" class="card-img-top" alt="{{ $product->title }}" style="height:180px;object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $product->title }}</h5>
                    <p class="card-text mb-1">₦{{ number_format($product->price,0) }}</p>
                    <p class="card-text small text-muted">{{ Str::limit($product->description, 60) }}</p>
                </div>
            </label>
        </div>
    @endforeach
</div>
<style>
.product-select-card input[type="radio"]:checked + .card {
    border: 2px solid #007bff;
}
.product-select-card {
    transition: box-shadow 0.2s;
}
.product-select-card:hover {
    box-shadow: 0 0 0 2px #007bff33;
}
</style>