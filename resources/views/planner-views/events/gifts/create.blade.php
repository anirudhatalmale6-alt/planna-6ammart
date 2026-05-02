@extends('layouts.dashboard')
@section('content')
<h1>Add Gift for {{ $event->title }}</h1>
<form action="{{ route('planner.events.gifts.store', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Gift Product</label>
        @php($products = App\Models\GiftProduct::active()->get())
        @include('components.gift-product-grid', ['products' => $products, 'selectedProductId' => old('gift_product_id')])
    </div>
    <div class="form-group">
        <label>Target Amount</label>
        <input type="number" name="target_amount" class="form-control" min="0">
    </div>
    <div class="form-group">
        <label>Contribution Mode</label>
        <select name="contribution_mode" class="form-control">
            <option value="both">Both</option>
            <option value="money">Money</option>
            <option value="item">Item</option>
        </select>
    </div>
    <!-- Image is managed by admin product, not here -->
    <button type="submit" class="btn btn-success">Add Gift</button>
</form>
@endsection