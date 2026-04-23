@extends('layouts.admin')

@section('title', 'Order Detail')

@section('content')
    <h1>Order Detail</h1>
    <p>Admin order detail placeholder for {{ $order->order_number ?? 'selected order' }}.</p>
@endsection
