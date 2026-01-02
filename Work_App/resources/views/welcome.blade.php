<x-main-layout title="Euphoria - Find your best gloss">
    <div x-data="{show:false}" x-init="setTimeout(() => show = true, 300)">
        <div class="inline-flex items-center mb-2" x-cloak x-show="show" x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <h4 class="text-sm text-white/60 rounded-full bg-white/10 px-3 py-1 w-fit">Euphoria</h4>
            
        </div>

         <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">

            <h1 class="text-4xl sm:text-6xl md:text-8xl font-bold mb-6 tracking-tight ">
                    <span class="text-white">Find Your</span> <br>
                    <span class="text-white/60 font-serif italic">Best Gloss</span>

            </h1>            
        </div>


        <div class="mb-6" x-cloak x-show="show" x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">

            <p class="text-white/60 text-lg">Shine with confidence — let your lips steal the spotlight.</p>         
        </div>

        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">

            <a href="{{ route('register') }}" class="rounded-lg bg-white/10 px-4 py-2 text-white">Create an Account</a>
             <a href="{{ route('login') }}" class="rounded-lg bg-gradient-to-r from-indigo-500 to-rose-500 px-4 py-2 text-white">Login</a>
        </div>


    </div>
</x-main-layout>