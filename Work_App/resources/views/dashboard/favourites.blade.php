<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Favorites | Euphoria Lipgloss</title>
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
              <a href="{{ asset('dashboard') }}" class="hover:text-pink-500">Home</a>
              <a href="{{ asset('favourites') }}" class="text-pink-500 font-semibold">Favorites</a>
              <a href="{{ asset('cart') }}" class="hover:text-pink-500">Cart</a>
            </nav>
          </div>
        </div>
      </div>
    </header>

    
    <div class="max-w-6xl mx-auto px-4 py-10">

    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-2 mt-2" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

        <h1 class="text-2xl font-bold mb-6">💖 Your Favourite Products</h1>

        @if(count($favourites) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($favourites as $product)
                    <div class="bg-white rounded-xl p-4 shadow hover:shadow-md transition">
                        <img src="{{ asset('storage/' . $product['image']) }}" 
                             alt="{{ $product['name'] }}" 
                             class="w-full h-44 object-contain rounded-md bg-gray-100 p-1">
                        
                        <h4 class="mt-3 font-medium text-sm">{{ $product['name'] }}</h4>
                        <p class="text-xs text-gray-500">Favourite Product</p>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="text-sm font-semibold">${{ number_format($product['price'],2) }}</div>
                            <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 bg-pink-500 text-white rounded-md text-xs">
                                    Add to Cart
                                </button>
                            </form>
                        </div>

                        <form action="{{ route('favourites.remove', $product['id']) }}" method="POST" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-gray-500 hover:text-red-500">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg p-6 shadow text-center">
                <p class="text-gray-600">You haven’t added any favourites yet 💔</p>
                <a href="{{ route('dashboard') }}" class="mt-4 inline-block px-4 py-2 bg-pink-500 text-white rounded-md hover:bg-pink-600">
                    Back to Shop
                </a>
            </div>
        @endif
    </div>
</body>
</html>
