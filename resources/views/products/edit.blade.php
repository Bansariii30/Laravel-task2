@extends('layouts.dashboard')

@section('title', 'Edit Product')
@section('heading', 'Edit Product')
@section('breadcrumbs')
    <a href="/dashboard">Dashboard</a> / <a href="{{ route('products.index') }}">Products</a> / Edit
@endsection

@section('content')
    <form method="POST" action="{{ route('products.update', $product) }}" style="max-width:640px" class="card">
        @csrf
        @method('PUT')
        <label>
            Name
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </label>
        <label>
            Price
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
        </label>
        <label>
            Special price (optional)
            <input type="number" step="0.01" name="special_price" value="{{ old('special_price', $product->special_price) }}">
        </label>
        <label>
            Description
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </label>
        <label>
            Status
            <select name="status" required>
                <option value="1" {{ old('status', (string) $product->status) == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status', (string) $product->status) == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </label>
        <div style="display:flex; gap:.5rem; margin-top:.5rem;">
            <button type="submit">Save</button>
            <a href="{{ route('products.index') }}" role="button" class="secondary">Cancel</a>
        </div>
    </form>
@endsection


