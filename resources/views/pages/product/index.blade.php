@extends('layouts.storefront')

@section('title', 'Products')

@section('content')
    <h1>{{ $category->name ?? 'Cafe Menu' }}</h1>
    <p>Product listing placeholder for the Nikalua menu catalog.</p>
@endsection
