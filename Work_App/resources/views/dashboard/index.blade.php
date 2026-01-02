<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria - Lipgloss</title>
    <meta name="description" content="Lipgloss store demo built with Tailwind only (no external CSS)" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      .product-image { transition: transform .25s ease; }
      .product-image:hover { transform: scale(1.04); }
      html 
      {
        scroll-behavior: smooth;
      }
    </style>
  </head>
  <body class="bg-gray-50 text-gray-800 antialiased">
    <!-- NAV -->
    <header class="bg-white shadow-sm sticky top-0 z-40">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold"><img src="Euphoria.jpg" alt="" class="rounded-full"><img src="{{ asset('images/Euphoria.jpg') }}" alt="" class="rounded-full"></div>
              <span class="hidden sm:inline-block font-semibold">Euphoria</span>
            </a>
            <nav class="hidden md:flex items-center gap-4 text-sm text-gray-600">
              <a href="#collections" class="hover:text-pink-500">Collections</a>
              <a href="#about" class="hover:text-pink-500">About</a>
              <a href="#contact" class="hover:text-pink-500">Contact</a>
            </nav>
          </div>

          <div class="flex items-center gap-4">

          

            <a href="{{ route('favourites') }}" class="relative p-2 rounded-md hover:bg-gray-100" aria-label="wishlist">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364 4.318 12.682a4.5 4.5 0 010-6.364z" />
    </svg>
    <span class="absolute -top-1 -left-1 bg-pink-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
        {{ count(session('favourites', [])) }}
    </span>
</a>

            <a href="{{ route('cart') }}" id="cartBtn" class="relative p-2 rounded-md hover:bg-gray-100" aria-label="cart">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 7h14l-2-7M10 21a1 1 0 11-2 0 1 1 0 012 0zm8 0a1 1 0 11-2 0 1 1 0 012 0z" />
              </svg>
              <span id="cartCount" class="absolute -top-1 -left-1 bg-pink-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                {{ count(session('cart', [])) }}
            </span>

            </a>
            <!-- Mobile menu button -->
            <button id="mobileMenuBtn" class="md:hidden p-2 rounded-md hover:bg-gray-100">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>

            @auth
<div class="relative">
    <button id="userMenuButton" class="flex items-center space-x-2 bg-gray-100 px-3 py-2 rounded-lg hover:bg-gray-200">
        <span class="text-gray-800 font-medium">{{ auth()->user()->name }}</span>
        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div id="userDropdown"
        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-gray-100 z-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                Logout
            </button>
        </form>
    </div>
</div>
@endauth
          </div>
        </div>
      </div>

      <!-- Mobile menu -->
      <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 flex flex-col gap-2">
          <a href="#collections" class="py-2">Collections</a>
          <a href="#about" class="py-2">About</a>
          <a href="#contact" class="py-2">Contact</a>
        </div>
      </div>
    </header>

    <!-- HERO -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        
        <div>
          <p class="text-sm uppercase text-pink-500 font-medium">Limited Offer</p>
          <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold">Luxury Lip Gloss Collection — Euphoria</h1>
          <p class="mt-4 text-gray-600">Moisturizing formulas, non-sticky shine, and shades for every occasion. Discover your favorite shade today.</p>

          <div class="mt-6 flex gap-3">
            <a href="#collections" class="inline-flex items-center gap-2 px-5 py-3 bg-pink-500 text-white rounded-md shadow hover:opacity-95">Shop Now</a>
          </div>

          <div class="mt-6 grid grid-cols-3 gap-2 max-w-xs">
            <div class="h-16 rounded-md bg-gradient-to-b from-pink-300 to-pink-600"></div>
            <div class="h-16 rounded-md bg-gradient-to-b from-amber-300 to-rose-500"></div>
            <div class="h-16 rounded-md bg-gradient-to-b from-purple-300 to-indigo-500"></div>
          </div>
        </div>

        <div class="relative">
          <div class="rounded-2xl shadow-lg overflow-hidden">
            <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1200&q=60" alt="lipgloss hero" class="w-full h-80 object-cover" />
          </div>
        </div>
      </section>

      <!-- Collections -->
       @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-2 mt-2" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif
      <section id="collections" class="mt-12">
  <div class="flex items-center justify-between">
    <h2 class="text-xl font-semibold">Shades Collection</h2>
    <div class="flex items-center gap-3">
                  <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-3">
    <input 
        type="search" 
        name="search"
        value="{{ request('search') }}"
        placeholder="Search"
        class="px-3 py-2 rounded-md border border-gray-200 focus:outline-none focus:ring-2 focus:ring-pink-300"
    />

    <select name="sort" onchange="this.form.submit()" class="px-3 py-2 rounded-md border border-gray-200">
        <option value="">Sort: Default</option>
        <option value="best" {{ request('sort') == 'best' ? 'selected' : '' }}>Best Selling</option>
        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low → High</option>
        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High → Low</option>
    </select>

    <button 
        type="submit"
        class="px-3 py-2 bg-pink-500 text-white rounded-md hover:bg-pink-600">
        Filter
    </button>
</form>

    </div>
  </div>


  <div id="products" class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    
  @forelse ($products as $product)
  
  <article class="bg-white rounded-xl p-4 shadow hover:shadow-md transition">
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-44 object-contain rounded-md product-image bg-gray-100 p-1 ">
    <h4 class="mt-3 font-medium text-sm">{{ $product->name }}</h4>
    <p class="text-xs text-gray-500">{{ $product->Category->name }}</p>
    <div class="mt-3 flex items-center justify-between">
      <div>
        <div class="text-sm font-semibold">${{ number_format($product->price,2) }}</div>
      </div>
      <div class="flex items-center">
      <form action="{{ route('favourites.add', $product->id) }}" method="POST" class="inline">
    @csrf
    @php
  $isFavourite = session('favourites') && array_key_exists($product->id, session('favourites'));
@endphp

<button 
  type="submit"
  class="favorite-btn"
  data-product-id="{{ $product->id }}"
  aria-label="Add to favourites">
  <svg xmlns="http://www.w3.org/2000/svg" 
       class="h-6 w-6 {{ $isFavourite ? 'text-pink-500' : 'text-gray-400' }} hover:text-pink-500 transition mt-2 mx-2"
       fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 
             4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 
             4.5 0 010-6.364z" />
  </svg>
</button>

</form>

      <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf
        <button class="px-3 py-1 bg-pink-500 text-white rounded-md text-xs">Add to Cart</button>
      </form>
      </div>
    </div>
  </article>
  @empty
  <p>No products available.</p>
  @endforelse
  </div>
</section>


      <!-- About -->
      <section id="about" class="mt-12">
        <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl p-6">
          <h4 class="font-semibold">About Euphoria</h4>
          <p class="mt-2 text-gray-600">Euphoria is a modern beauty brand founded in 2025, dedicated to creating high-quality lip glosses that combine luxury, comfort, and style Our mission is to help every woman shine with confidence through simple, affordable, and long-lasting beauty.
             </p>
       
        </div>
      </section>

      <!-- Contact -->
      <section id="contact" class="mt-8 mb-16 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl p-6 shadow-sm">
          <h5 class="font-semibold">Contact Us</h5>
          <p class="mt-2 text-sm text-gray-600">info@Eu-lipgloss.com — Shipping within Egypt</p>
        </div>
        <form class="bg-white rounded-xl p-6 shadow-sm">
          <label class="block">Name <input required class="mt-2 w-full px-3 py-2 border rounded-md" /></label>
          <label class="block mt-4">Message <textarea required class="mt-2 w-full px-3 py-2 border rounded-md"></textarea></label>
          <div class="mt-4">
            <button class="px-4 py-2 bg-pink-500 text-white rounded-md">Send</button>
          </div>
        </form>
      </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t">
      <div class="max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-sm text-gray-600">© Euphoria Lipgloss — All rights reserved</div>
        <div class="flex items-center gap-4">
          <a href="#" class="text-sm">Privacy Policy</a>
          <a href="#" class="text-sm">Shipping</a>
          <a href="#" class="text-sm">FAQ</a>
        </div>
      </div>
    </footer>


    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const btn = document.getElementById("userMenuButton");
        const menu = document.getElementById("userDropdown");

        btn?.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add("hidden");
            }
        });
    });

    document.querySelectorAll('.favorite-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        // ما نعيد تحميل الصفحة فوراً
        e.target.closest('svg').classList.toggle('text-pink-500');
    });
});
</script>


    <!-- Product template + simple JS (same as before) -->
  

  </body>
</html>
