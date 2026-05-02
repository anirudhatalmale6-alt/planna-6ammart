@extends('layouts.dashboard')
@section('content')
<h1>Edit Gift for {{ $event->title }}</h1>
<form action="{{ route('planner.events.gifts.update', [$event->id, $gift->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Gift Product</label>
        @php($products = App\Models\GiftProduct::active()->get())
        @include('components.gift-product-grid', ['products' => $products, 'selectedProductId' => old('gift_product_id', $gift->gift_product_id)])
    </div>
    <div class="form-group">
        <label>Target Amount</label>
        <input type="number" name="target_amount" class="form-control" min="0" value="{{ $gift->target_amount }}">
    </div>
    <div class="form-group">
        <label>Contribution Mode</label>
        <select name="contribution_mode" class="form-control">
            <option value="both" @selected($gift->contribution_mode=='both')>Both</option>
            <option value="money" @selected($gift->contribution_mode=='money')>Money</option>
            <option value="item" @selected($gift->contribution_mode=='item')>Item</option>
        </select>
    </div>
    <!-- Image is managed by admin product, not here -->
    <button type="submit" class="btn btn-success">Update Gift</button>
</form>
@endsection