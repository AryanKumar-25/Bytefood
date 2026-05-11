<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-12">
        <div class="container mx-auto px-6">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-sm font-medium text-gray-400 mb-8">
                <a href="index.php" class="hover:text-[#FF4D2D]">Home</a>
                <iconify-icon icon="lucide:chevron-right"></iconify-icon>
                <span class="text-[#111111]">Restaurants</span>
            </div>

            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Sidebar Filters -->
                <aside class="w-full lg:w-72 space-y-10">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#111111] mb-6">Filters</h3>
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-5 h-5 rounded-md border-gray-200 text-[#FF4D2D] focus:ring-[#FF4D2D]/20">
                                <span class="text-gray-600 font-medium group-hover:text-[#FF4D2D]">Fast Delivery</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-5 h-5 rounded-md border-gray-200 text-[#FF4D2D] focus:ring-[#FF4D2D]/20">
                                <span class="text-gray-600 font-medium group-hover:text-[#FF4D2D]">New on BiteDash</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-5 h-5 rounded-md border-gray-200 text-[#FF4D2D] focus:ring-[#FF4D2D]/20">
                                <span class="text-gray-600 font-medium group-hover:text-[#FF4D2D]">Ratings 4.0+</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-5 h-5 rounded-md border-gray-200 text-[#FF4D2D] focus:ring-[#FF4D2D]/20">
                                <span class="text-gray-600 font-medium group-hover:text-[#FF4D2D]">Offers</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-extrabold text-[#111111] mb-6">Cuisines</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <button class="px-4 py-2 rounded-xl border border-gray-100 text-left font-bold text-gray-600 hover:border-[#FF4D2D] hover:text-[#FF4D2D] hover:bg-[#FF4D2D]/5 transition-all">American</button>
                            <button class="px-4 py-2 rounded-xl border border-[#FF4D2D] text-left font-bold text-[#FF4D2D] bg-[#FF4D2D]/5 transition-all">Burgers</button>
                            <button class="px-4 py-2 rounded-xl border border-gray-100 text-left font-bold text-gray-600 hover:border-[#FF4D2D] hover:text-[#FF4D2D] hover:bg-[#FF4D2D]/5 transition-all">Italian</button>
                            <button class="px-4 py-2 rounded-xl border border-gray-100 text-left font-bold text-gray-600 hover:border-[#FF4D2D] hover:text-[#FF4D2D] hover:bg-[#FF4D2D]/5 transition-all">Japanese</button>
                            <button class="px-4 py-2 rounded-xl border border-gray-100 text-left font-bold text-gray-600 hover:border-[#FF4D2D] hover:text-[#FF4D2D] hover:bg-[#FF4D2D]/5 transition-all">Healthy</button>
                        </div>
                    </div>
                </aside>

                <!-- Restaurant List -->
                <div class="flex-1">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
                        <h1 class="text-3xl font-extrabold text-[#111111]">Burgers in New York</h1>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-400">Sort by:</span>
                            <select class="bg-white border border-gray-100 rounded-xl px-4 py-2 font-bold text-[#111111] focus:outline-none focus:border-[#FF4D2D]">
                                <option>Relevance</option>
                                <option>Delivery Time</option>
                                <option>Rating</option>
                                <option>Cost: Low to High</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- Card 1 -->
                        <a href="menu.php" class="group block">
                            <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                                <img src="https://images.unsplash.com/photo-1514326640560-7d063ef2aed5?auto=format&fit=crop&q=80&w=800" alt="The Burger Co" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute bottom-6 left-6 flex gap-2">
                                    <div class="px-4 py-2 bg-[#FFB300] text-[#111111] rounded-xl text-xs font-extrabold shadow-lg">FLAT 20% OFF</div>
                                    <div class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-xl text-xs font-extrabold text-[#111111] shadow-lg">20-30 MIN</div>
                                </div>
                            </div>
                            <div class="space-y-2 px-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">The Burger Co.</h3>
                                    <div class="flex items-center gap-1 px-2 py-1 bg-green-500 text-white rounded-lg text-sm font-bold">
                                        <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                        4.5
                                    </div>
                                </div>
                                <p class="text-gray-500 font-medium">Burgers, Beverages, Desserts • $20 for two</p>
                            </div>
                        </a>

                        <!-- Card 2 -->
                        <a href="menu.php" class="group block">
                            <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=800" alt="Burger King" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute bottom-6 left-6 flex gap-2">
                                    <div class="px-4 py-2 bg-[#FF4D2D] text-white rounded-xl text-xs font-extrabold shadow-lg">FREE DELIVERY</div>
                                    <div class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-xl text-xs font-extrabold text-[#111111] shadow-lg">15-25 MIN</div>
                                </div>
                            </div>
                            <div class="space-y-2 px-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Stacked & Loaded</h3>
                                    <div class="flex items-center gap-1 px-2 py-1 bg-green-500 text-white rounded-lg text-sm font-bold">
                                        <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                        4.2
                                    </div>
                                </div>
                                <p class="text-gray-500 font-medium">Gourmet Burgers, Sides • $25 for two</p>
                            </div>
                        </a>

                        <!-- Card 3 -->
                        <a href="menu.php" class="group block">
                            <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                                <img src="https://images.unsplash.com/photo-1521305916504-4a1121188589?auto=format&fit=crop&q=80&w=800" alt="Five Guys" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute bottom-6 left-6 flex gap-2">
                                    <div class="px-4 py-2 bg-[#FFB300] text-[#111111] rounded-xl text-xs font-extrabold shadow-lg">EXTRA SAVINGS</div>
                                    <div class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-xl text-xs font-extrabold text-[#111111] shadow-lg">35-45 MIN</div>
                                </div>
                            </div>
                            <div class="space-y-2 px-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Meat & Greet</h3>
                                    <div class="flex items-center gap-1 px-2 py-1 bg-green-500 text-white rounded-lg text-sm font-bold">
                                        <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                        4.7
                                    </div>
                                </div>
                                <p class="text-gray-500 font-medium">Artisan Burgers, Shakes • $35 for two</p>
                            </div>
                        </a>

                        <!-- Card 4 -->
                        <a href="menu.php" class="group block">
                            <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                                <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&q=80&w=800" alt="Shake Shack" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute bottom-6 left-6 flex gap-2">
                                    <div class="px-4 py-2 bg-[#FF4D2D] text-white rounded-xl text-xs font-extrabold shadow-lg">HOT DEALS</div>
                                    <div class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-xl text-xs font-extrabold text-[#111111] shadow-lg">20-30 MIN</div>
                                </div>
                            </div>
                            <div class="space-y-2 px-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Buns of Fury</h3>
                                    <div class="flex items-center gap-1 px-2 py-1 bg-green-50 text-green-600 rounded-lg text-sm font-bold">
                                        <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                        4.1
                                    </div>
                                </div>
                                <p class="text-gray-500 font-medium">Fast Food, Burgers • $15 for two</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
