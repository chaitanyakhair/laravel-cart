<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <script src="https://cdn.tailwindcss.com"></script> <!-- Bonus: Tailwind CSS CDN -->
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

<h1 class="text-2xl font-bold mb-4">Products</h1>

<table class="min-w-full border-collapse border border-gray-300">
    <thead>
        <tr>
            <th class="border border-gray-300 px-4 py-2">Name</th>
            <th class="border border-gray-300 px-4 py-2">Price</th>
            <th class="border border-gray-300 px-4 py-2">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $id => $product)
        <tr>
            <td class="border border-gray-300 px-4 py-2">{{ $product['name'] }}</td>
            <td class="border border-gray-300 px-4 py-2">${{ $product['price'] }}</td>
            <td class="border border-gray-300 px-4 py-2">
                <form action="{{ route('cart.add', $id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">Add to Cart</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('cart.view') }}" class="mt-6 inline-block bg-green-500 text-white px-4 py-2 rounded">View Cart</a>

</body>
</html>
