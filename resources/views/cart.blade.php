<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6">

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 mb-6 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 mb-6 rounded">
        {{ session('error') }}
    </div>
@endif

<h1 class="text-2xl font-bold mb-4">Your Cart</h1>

@if(count($cart) === 0)
    <p>Your cart is empty.</p>
@else
<table class="min-w-full border-collapse border border-gray-300 mb-6">
    <thead>
        <tr>
            <th class="border border-gray-300 p-2">Product</th>
            <th class="border border-gray-300 p-2">Price</th>
            <th class="border border-gray-300 p-2">Quantity</th>
            <th class="border border-gray-300 p-2">Subtotal</th>
            <th class="border border-gray-300 p-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cart as $id => $item)
        <tr>
            <td class="border border-gray-300 p-2">{{ $item['name'] }}</td>
            <td class="border border-gray-300 p-2">${{ $item['price'] }}</td>
            <td class="border border-gray-300 p-2">
                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center space-x-2">
                    @csrf
                    <button type="submit" name="action" value="decrease" class="bg-gray-300 px-2 rounded text-black" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                    <span class="px-2">{{ $item['quantity'] }}</span>
                    <button type="submit" name="action" value="increase" class="bg-gray-300 px-2 rounded text-black">+</button>
                </form>
            </td>
            <td class="border border-gray-300 p-2">${{ $item['price'] * $item['quantity'] }}</td>
            <td class="border border-gray-300 p-2">
                <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 px-3 py-1 rounded text-white">Remove</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="text-right mb-6 font-bold text-lg">Grand Total: ${{ $total }}</div>

<form action="{{ route('cart.clear') }}" method="POST" class="inline-block mr-4">
    @csrf
    <button type="submit" class="bg-gray-600 px-4 py-2 rounded text-white">Clear Cart</button>
</form>

<form action="{{ route('cart.checkout') }}" method="POST" class="inline-block">
    @csrf
    <button type="submit" class="bg-green-600 px-4 py-2 rounded text-white">Checkout</button>
</form>

@endif

<br><br>
<a href="{{ route('products') }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded">Back to Products</a>

</body>
</html>
