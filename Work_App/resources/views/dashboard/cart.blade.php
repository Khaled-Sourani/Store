<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cart | Euphoria Lipgloss</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-50 text-gray-800 antialiased">
    <!-- NAV -->
    <header class="bg-white shadow-sm sticky top-0 z-40">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center gap-6">
            <a href="{{ asset('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold"><img src="{{ asset('images/Euphoria.jpg') }}" alt="" class="rounded-full"></div>
              <span class="hidden sm:inline-block font-semibold">Euphoria</span>
            </a>
            <nav class="hidden md:flex items-center gap-4 text-sm text-gray-600">
              <a href="{{ route('dashboard') }}" class="hover:text-pink-500">Home</a>
              <a href="{{ route('favourites') }}" class="hover:text-pink-500">Favorites</a>
              <a href="{{ route('cart') }}" class="text-pink-500 font-semibold">Cart</a>
            </nav>
          </div>
        </div>
      </div>
    </header>


    <!-- Cart Section -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <h2 class="text-3xl font-semibold mb-10 text-center">Your Shopping Cart</h2>
      <div class="space-y-6">
        <!-- Cart Item -->
        <div class="max-w-4xl mx-auto p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Shopping cart
</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 text-center py-2 rounded-lg mb-4 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-center border-collapse">
                    <thead>
                        <tr class="bg-blue-100 text-gray-700">
                            <th class="p-3">Product</th>
                            <th class="p-3">Price</th>
                            <th class="p-3">Quantity</th>
                            <th class="p-3">Image</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                            @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-medium">{{ $item['name'] }}</td>
                                <td class="p-3">${{ number_format($item['price'], 2) }} </td>
                                <td class="p-3">{{ $item['quantity'] }}</td>
                                <td class="p-3"><img src="{{ asset('storage/' . $item['image']) }}" 
                                                 alt="{{ $item['name'] }}" 
                                                 class="w-48 h-48 object-contain rounded-lg shadow-md bg-gray-100 p-2"></td>
                                <td class="p-3 font-semibold text-blue-600">${{ number_format($subtotal, 2) }}</td>
                                <td class="p-3">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-between items-center mt-6">
                <h3 class="text-xl font-bold text-green-600">Total: ${{ number_format($total, 2) }}</h3>
                <div class="flex gap-3">
                    <form action="{{ route('cart.clear') }}" method="POST">@csrf
                        <button class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">Cancel Order</button>
                    </form>

                    <form action="{{ route('cart.checkout') }}" method="POST">@csrf
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Checkout</button>
                    </form>
                </div>
            </div>
        @else
            <div class="text-center py-10">
                <p class="text-gray-500 text-lg">Shopping cart is Empty!</p>
                <a href="{{ url('dashboard') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Explore Products</a>
            </div>
        @endif
    </div>
</div>
    </main>

    <footer class="bg-white border-t mt-16">
      <div class="max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-sm text-gray-600">© NR Lipgloss — All rights reserved</div>
        <div class="flex items-center gap-4">
          <a href="#" class="text-sm">Privacy Policy</a>
          <a href="#" class="text-sm">Shipping</a>
          <a href="#" class="text-sm">FAQ</a>
        </div>
      </div>
    </footer>
  </body>
</html>
