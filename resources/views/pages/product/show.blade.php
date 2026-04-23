@extends('layouts.storefront')

@section('title', $product->name ?? 'Product')

@section('content')
    <h1>{{ $product->name ?? 'Selected Product' }}</h1>
    <p>Product detail placeholder for the selected menu item.</p>
@endsection
