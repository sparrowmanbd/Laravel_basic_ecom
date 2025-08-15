@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold mb-6 text-center">Checkout</h1>
        <div class="mb-6">
            @foreach($cart as $item)
                <div class="flex justify-between items-center py-2 border-b">
                    <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                    <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                </div>
            @endforeach
            <div class="flex justify-between items-center font-bold text-xl mt-4">
                <span>Total:</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <!-- This is where you would add a payment form or user information fields -->
            <button type="submit" class="w-full bg-blue-500 text-white font-bold py-3 px-6 rounded-full hover:bg-blue-600 transition duration-300 ease-in-out">
                Complete Order
            </button>
        </form>
    </div>
@endsection