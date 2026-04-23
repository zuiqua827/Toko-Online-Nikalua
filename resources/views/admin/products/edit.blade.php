@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
    <h1>Edit Product</h1>
    <p>Admin product edit placeholder for {{ $product->name ?? 'selected product' }}.</p>
@endsection
