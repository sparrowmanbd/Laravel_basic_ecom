@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>

    @if (empty($cart))
        <p class="text-gray-600">Your cart is empty.</p>
    @else
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($cart as $id => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item['name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ number_format($item['price'], 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item['quantity'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit" class="text-red-600 hover:text-red-900">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6 flex justify-end items-center">
            <span class="text-2xl font-bold text-gray-800">Total: ${{ number_format($total, 2) }}</span>
            <a href="{{ route('checkout.index') }}" class="ml-4 bg-green-500 text-white font-bold py-3 px-6 rounded-full hover:bg-green-600 transition duration-300 ease-in-out">
                Proceed to Checkout
            </a>
        </div>
    @endif
@endsection