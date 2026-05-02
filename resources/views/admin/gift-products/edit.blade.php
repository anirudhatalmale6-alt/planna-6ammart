@extends('layouts.admin')
@section('content')
<h1>Edit Gift Product</h1>
<form action="{{ route('admin.gift-products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $product->title }}" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $product->description }}</textarea>
    </div>
    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" class="form-control" min="0" value="{{ $product->price }}">
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" @selected($product->status=='active')>Active</option>
            <option value="inactive" @selected($product->status=='inactive')>Inactive</option>
        </select>
    </div>
    <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="Gift image" style="max-width:120px; margin-top:10px;">
        @endif
    </div>
    <button type="submit" class="btn btn-success">Update Product</button>
</form>
@endsection