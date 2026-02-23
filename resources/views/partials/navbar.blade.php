<nav x-data="{ open: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="scrolled ? 'bg-meta-dark/80 backdrop-blur-lg border-b border-slate-800' : 'bg-transparent'"
     class="fixed w-full z-50 transition-all duration-300">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="text-2xl font-black text-white tracking-tighter">
                META<span class="text-meta-indigo">TECH</span>
            </div>

            <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
                <a href="#solutions" class="text-slate-300 hover:text-white transition">Solutions</a>
                <a href="#pourquoi" class="text-slate-300 hover:text-white transition">Pourquoi Nous ?</a>
                <a href="https://wa.me/225XXXXXXXX" class="bg-meta-indigo text-white px-6 py-2 rounded-full font-bold hover:scale-105 transition-transform shadow-lg shadow-indigo-500/20">
                    Devis Gratuit
                </a>
            </div>

            <button @click="open = !open" class="md:hidden text-white">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16m-7 6h7" stroke-width="2" stroke-linecap="round"/></svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak class="md:hidden bg-slate-900 mt-4 p-4 rounded-xl border border-slate-800">
            <a href="#solutions" class="block py-2 text-slate-300">Solutions</a>
            <a href="#pourquoi" class="block py-2 text-slate-300">Pourquoi Nous ?</a>
            <a href="https://wa.me/225XXXXXXXX" class="block py-2 text-meta-indigo font-bold">WhatsApp</a>
        </div>
    </div>
</nav>