@extends('layouts.dashboard')

@section('title', 'Add Product')
@section('heading', 'Add Product')
@section('breadcrumbs')
    <a href="/dashboard">Dashboard</a> / <a href="{{ route('products.index') }}">Products</a> / Add
@endsection

@section('content')
    <form method="POST" action="{{ route('products.store') }}" style="max-width:640px" class="card">
        @csrf
        <label>
            Name
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>
            Price
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
        </label>
        <label>
            Special price (optional)
            <input type="number" step="0.01" name="special_price" value="{{ old('special_price') }}">
        </label>
        <label>
            Description
            <textarea name="description">{{ old('description') }}</textarea>
        </label>
        <label>
            Status
            <select name="status" required>
                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </label>
        <div style="display:flex; gap:.5rem; margin-top:.5rem;">
            <button type="submit">Create</button>
            <a href="{{ route('products.index') }}" role="button" class="secondary">Cancel</a>
        </div>
    </form>
@endsection


