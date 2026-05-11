<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 py-4">
    <div class="container mx-auto px-6 flex items-center justify-between">
        <a href="index.php" class="flex items-center gap-2 group">
            <div class="w-10 h-10 bg-[#FF4D2D] rounded-xl flex items-center justify-center rotate-3 transition-transform group-hover:rotate-0 shadow-lg shadow-[#FF4D2D]/30">
                <iconify-icon icon="lucide:utensils" class="text-white text-2xl"></iconify-icon>
            </div>
            <span class="text-2xl font-extrabold tracking-tighter text-[#111111]">BiteDash</span>
        </a>
        <div class="hidden md:flex items-center gap-8">
            <a href="index.php" class="nav-item text-gray-600 hover:text-[#FF4D2D] font-bold transition-colors">Home</a>
            <a href="restaurants.php" class="nav-item text-gray-600 hover:text-[#FF4D2D] font-bold transition-colors">Restaurants</a>
            <a href="offers.php" class="nav-item text-gray-600 hover:text-[#FF4D2D] font-bold transition-colors">Offers</a>
            <a href="support.php" class="nav-item text-gray-600 hover:text-[#FF4D2D] font-bold transition-colors">Help</a>
        </div>
        <div class="flex items-center gap-4">
            <button class="flex items-center gap-2 text-gray-700 hover:text-[#FF4D2D] font-bold transition-colors group">
                <iconify-icon icon="lucide:search" class="text-xl group-hover:scale-110 transition-transform"></iconify-icon>
                <span class="hidden sm:inline">Search</span>
            </button>
            <a href="cart.php" class="relative p-2 text-gray-700 hover:text-[#FF4D2D] transition-colors group">
                <iconify-icon icon="lucide:shopping-cart" class="text-2xl group-hover:scale-110 transition-transform"></iconify-icon>
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-[#FF4D2D] text-white text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-white">3</span>
            </a>
            <a href="login.php" class="hidden sm:block px-6 py-2.5 rounded-full border border-gray-200 text-gray-800 font-bold hover:bg-gray-50 transition-all hover:border-[#FF4D2D] hover:text-[#FF4D2D]">Log In</a>
            <a href="register.php" class="px-6 py-2.5 rounded-full bg-[#FF4D2D] text-white font-bold shadow-lg shadow-[#FF4D2D]/30 hover:shadow-xl hover:translate-y-[-2px] transition-all active:scale-95">Sign Up</a>
        </div>
    </div>
</nav>
