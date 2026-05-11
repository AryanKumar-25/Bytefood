<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Burger Co. Menu - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main>
        <!-- Restaurant Header -->
        <section class="bg-white border-b border-gray-100 py-12">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row gap-10 items-start md:items-center">
                    <div class="w-full md:w-80 h-56 rounded-[2.5rem] overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1514326640560-7d063ef2aed5?auto=format&fit=crop&q=80&w=800" alt="The Burger Co" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 space-y-6">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="px-3 py-1 bg-green-500 text-white rounded-lg text-sm font-bold flex items-center gap-1">
                                <iconify-icon icon="lucide:star"></iconify-icon> 4.5
                            </span>
                            <span class="text-gray-400">•</span>
                            <span class="text-gray-500 font-bold">2.5k+ Ratings</span>
                            <span class="text-gray-400">•</span>
                            <span class="text-gray-500 font-bold">20-30 min</span>
                        </div>
                        <h1 class="text-5xl font-extrabold text-[#111111]">The Burger Co.</h1>
                        <p class="text-xl text-gray-500 font-medium">Burgers, Beverages, Desserts • New York City, NY</p>
                        <div class="flex items-center gap-6">
                            <div class="flex items-center gap-2 text-[#FFB300]">
                                <iconify-icon icon="lucide:tag" class="text-xl"></iconify-icon>
                                <span class="font-bold text-[#111111]">FLAT 20% OFF up to $50</span>
                            </div>
                            <button class="flex items-center gap-2 text-gray-400 hover:text-[#FF4D2D] font-bold transition-colors">
                                <iconify-icon icon="lucide:share-2" class="text-xl"></iconify-icon>
                                Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu Section -->
        <section class="py-12 pb-32">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row gap-12">
                    <!-- Category Tabs (Sticky) -->
                    <aside class="w-full lg:w-64">
                        <div class="sticky top-28 space-y-2">
                            <a href="#recommended" class="block px-6 py-4 rounded-2xl bg-[#FF4D2D] text-white font-extrabold shadow-lg shadow-[#FF4D2D]/20">Recommended</a>
                            <a href="#signature" class="block px-6 py-4 rounded-2xl text-gray-600 font-bold hover:bg-gray-50 transition-all">Signature Burgers</a>
                            <a href="#sides" class="block px-6 py-4 rounded-2xl text-gray-600 font-bold hover:bg-gray-50 transition-all">Sides & Fries</a>
                            <a href="#drinks" class="block px-6 py-4 rounded-2xl text-gray-600 font-bold hover:bg-gray-50 transition-all">Drinks</a>
                            <a href="#desserts" class="block px-6 py-4 rounded-2xl text-gray-600 font-bold hover:bg-gray-50 transition-all">Desserts</a>
                        </div>
                    </aside>

                    <!-- Items List -->
                    <div class="flex-1 space-y-16">
                        <div id="recommended">
                            <h2 class="text-3xl font-extrabold text-[#111111] mb-10 flex items-center gap-3">
                                Recommended
                                <span class="h-1 w-20 bg-[#FF4D2D] rounded-full"></span>
                            </h2>
                            <div class="grid grid-cols-1 gap-8">
                                <!-- Menu Item Card -->
                                <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 flex flex-col md:flex-row gap-8 hover:shadow-xl transition-all group">
                                    <div class="flex-1 space-y-4">
                                        <div class="flex items-center gap-2">
                                            <iconify-icon icon="lucide:circle-dot" class="text-green-500"></iconify-icon>
                                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-extrabold rounded uppercase tracking-wider">Bestseller</span>
                                        </div>
                                        <h3 class="text-2xl font-extrabold text-[#111111]">Classic Cheeseburger</h3>
                                        <p class="text-gray-500 font-medium leading-relaxed">
                                            Hand-pressed beef patty, cheddar cheese, caramelized onions, pickles, and our secret house sauce on a toasted brioche bun.
                                        </p>
                                        <div class="text-2xl font-extrabold text-[#111111]">$12.99</div>
                                    </div>
                                    <div class="relative w-full md:w-48 h-48 rounded-3xl overflow-hidden shadow-lg group-hover:scale-105 transition-transform duration-500">
                                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=400" alt="Cheeseburger" class="w-full h-full object-cover">
                                        <button class="absolute bottom-4 left-1/2 -translate-x-1/2 px-8 py-3 bg-white text-[#FF4D2D] font-extrabold rounded-xl shadow-xl hover:bg-[#FF4D2D] hover:text-white transition-all active:scale-95 border-2 border-transparent hover:border-white">
                                            ADD
                                        </button>
                                    </div>
                                </div>

                                <!-- Menu Item Card 2 -->
                                <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 flex flex-col md:flex-row gap-8 hover:shadow-xl transition-all group">
                                    <div class="flex-1 space-y-4">
                                        <div class="flex items-center gap-2">
                                            <iconify-icon icon="lucide:circle-dot" class="text-red-500"></iconify-icon>
                                            <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-extrabold rounded uppercase tracking-wider">Spicy</span>
                                        </div>
                                        <h3 class="text-2xl font-extrabold text-[#111111]">Texas Jalapeño Blaze</h3>
                                        <p class="text-gray-500 font-medium leading-relaxed">
                                            Double beef patty, pepper jack cheese, fresh jalapeños, spicy mayo, and crunchy onion rings.
                                        </p>
                                        <div class="text-2xl font-extrabold text-[#111111]">$14.99</div>
                                    </div>
                                    <div class="relative w-full md:w-48 h-48 rounded-3xl overflow-hidden shadow-lg group-hover:scale-105 transition-transform duration-500">
                                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&q=80&w=400" alt="Spicy Burger" class="w-full h-full object-cover">
                                        <button class="absolute bottom-4 left-1/2 -translate-x-1/2 px-8 py-3 bg-white text-[#FF4D2D] font-extrabold rounded-xl shadow-xl hover:bg-[#FF4D2D] hover:text-white transition-all active:scale-95 border-2 border-transparent hover:border-white">
                                            ADD
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="signature">
                            <h2 class="text-3xl font-extrabold text-[#111111] mb-10 flex items-center gap-3">
                                Signature Burgers
                                <span class="h-1 w-20 bg-[#FFB300] rounded-full"></span>
                            </h2>
                            <div class="grid grid-cols-1 gap-8">
                                <!-- Item 3 -->
                                <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 flex flex-col md:flex-row gap-8 hover:shadow-xl transition-all group">
                                    <div class="flex-1 space-y-4">
                                        <div class="flex items-center gap-2">
                                            <iconify-icon icon="lucide:circle-dot" class="text-green-500"></iconify-icon>
                                        </div>
                                        <h3 class="text-2xl font-extrabold text-[#111111]">Mushroom Swiss Delight</h3>
                                        <p class="text-gray-500 font-medium leading-relaxed">
                                            Sautéed wild mushrooms, creamy swiss cheese, and garlic aioli.
                                        </p>
                                        <div class="text-2xl font-extrabold text-[#111111]">$13.50</div>
                                    </div>
                                    <div class="relative w-full md:w-48 h-48 rounded-3xl overflow-hidden shadow-lg group-hover:scale-105 transition-transform duration-500">
                                        <img src="https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&q=80&w=400" alt="Mushroom Burger" class="w-full h-full object-cover">
                                        <button class="absolute bottom-4 left-1/2 -translate-x-1/2 px-8 py-3 bg-white text-[#FF4D2D] font-extrabold rounded-xl shadow-xl hover:bg-[#FF4D2D] hover:text-white transition-all active:scale-95 border-2 border-transparent hover:border-white">
                                            ADD
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Floating View Cart (Mobile & Desktop) -->
        <div class="fixed bottom-10 left-1/2 -translate-x-1/2 z-40 w-[calc(100%-3rem)] max-w-2xl">
            <a href="cart.php" class="flex items-center justify-between bg-[#111111] text-white p-6 rounded-3xl shadow-2xl hover:scale-105 transition-transform duration-300">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#FF4D2D] rounded-xl flex items-center justify-center">
                        <iconify-icon icon="lucide:shopping-bag" class="text-2xl"></iconify-icon>
                    </div>
                    <div>
                        <h4 class="font-extrabold">3 Items in Cart</h4>
                        <p class="text-xs font-bold text-gray-400">The Burger Co.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-2xl font-extrabold">$40.97</span>
                    <iconify-icon icon="lucide:chevron-right" class="text-2xl text-[#FF4D2D]"></iconify-icon>
                </div>
            </a>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
