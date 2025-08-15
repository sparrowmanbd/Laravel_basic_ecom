@extends('layouts.app')

<div class="container">
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ $product->image ?: 'https://placehold.co/400x300' }}" alt="{{ $product->name }}" class="w-full h-72 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-700 mb-4">{{ Str::limit($product->description, 50) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-gray-800">${{ number_format($product->price, 2) }}</span>
                        <a href="{{ route('cart.add', $product->id) }}" class="bg-blue-500 text-white font-bold py-2 px-4 rounded-full hover:bg-blue-600 transition duration-300 ease-in-out">
                            Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
</div>