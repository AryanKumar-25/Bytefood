<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiteDash - Your favorite meals, delivered in flash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        @view-transition {
            navigation: auto;
        }
    </style>
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main>
        <!-- Hero Section -->
        <section class="relative overflow-hidden pt-12 pb-24 md:pt-20 md:pb-32">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-8 animate-fade-in">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#FF4D2D]/10 rounded-full text-[#FF4D2D] font-bold text-sm">
                            <iconify-icon icon="lucide:zap"></iconify-icon>
                            <span>Fastest Delivery in Town</span>
                        </div>
                        <h1 class="text-5xl md:text-7xl font-extrabold text-[#111111] leading-[1.1] tracking-tight">
                            Your favorite meals, <span class="text-[#FF4D2D]">delivered in flash.</span>
                        </h1>
                        <p class="text-xl text-gray-500 font-medium max-w-lg leading-relaxed">
                            Craving something delicious? We bring the best restaurants right to your doorstep with lightning speed.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-1 relative group">
                                <iconify-icon icon="lucide:map-pin" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl group-focus-within:text-[#FF4D2D] transition-colors"></iconify-icon>
                                <input type="text" placeholder="Enter your delivery address" class="w-full pl-12 pr-4 py-5 bg-white border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] focus:ring-4 focus:ring-[#FF4D2D]/10 transition-all text-lg font-medium shadow-sm">
                            </div>
                            <button class="px-8 py-5 bg-[#FF4D2D] text-white font-bold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                                Find Food
                            </button>
                        </div>
                        
                        <div class="flex items-center gap-6 pt-4">
                            <div class="flex -space-x-4">
                                <img src="https://i.pravatar.cc/100?u=1" class="w-12 h-12 rounded-full border-4 border-white object-cover" alt="User">
                                <img src="https://i.pravatar.cc/100?u=2" class="w-12 h-12 rounded-full border-4 border-white object-cover" alt="User">
                                <img src="https://i.pravatar.cc/100?u=3" class="w-12 h-12 rounded-full border-4 border-white object-cover" alt="User">
                                <div class="w-12 h-12 rounded-full border-4 border-white bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">+12k</div>
                            </div>
                            <p class="text-sm font-bold text-gray-600">
                                <span class="text-[#FFB300]"><iconify-icon icon="lucide:star" class="inline align-middle"></iconify-icon> 4.9/5</span>
                                from 10k+ happy customers
                            </p>
                        </div>
                    </div>
                    
                    <div class="relative animate-fade-in stagger-1">
                        <div class="absolute -top-10 -left-10 w-40 h-40 bg-[#FFB300]/20 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-[#FF4D2D]/10 rounded-full blur-3xl"></div>
                        
                        <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-700 group">
                            <img src="hero_food_image_1778434709235.png" alt="Delicious Food" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            
                            <!-- Floating Card -->
                            <div class="absolute bottom-8 left-8 right-8 bg-white/90 backdrop-blur-md p-6 rounded-3xl border border-white/20 shadow-xl animate-bounce-slow">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-[#FF4D2D] rounded-xl flex items-center justify-center">
                                            <iconify-icon icon="lucide:clock" class="text-white text-2xl"></iconify-icon>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#111111]">Estimated Delivery</h4>
                                            <p class="text-sm font-medium text-gray-500">15 - 25 Minutes</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="block font-bold text-[#FF4D2D]">Free</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">On orders $20+</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <h2 class="text-4xl font-extrabold text-[#111111] mb-4">What's on your mind?</h2>
                        <p class="text-gray-500 font-medium">Explore by your favorite food categories</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-[#FF4D2D] hover:text-white hover:border-[#FF4D2D] transition-all">
                            <iconify-icon icon="lucide:chevron-left" class="text-xl"></iconify-icon>
                        </button>
                        <button class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-[#FF4D2D] hover:text-white hover:border-[#FF4D2D] transition-all">
                            <iconify-icon icon="lucide:chevron-right" class="text-xl"></iconify-icon>
                        </button>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    <!-- Category Card -->
                    <a href="restaurants.php?category=burger" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:burger" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Burgers</h3>
                    </a>
                    
                    <a href="restaurants.php?category=pizza" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:pizza" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Pizza</h3>
                    </a>

                    <a href="restaurants.php?category=sushi" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:fish" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Sushi</h3>
                    </a>

                    <a href="restaurants.php?category=pasta" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:soup" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Pasta</h3>
                    </a>

                    <a href="restaurants.php?category=healthy" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:salad" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Healthy</h3>
                    </a>

                    <a href="restaurants.php?category=desserts" class="group block text-center space-y-4">
                        <div class="aspect-square bg-gray-50 rounded-[2.5rem] p-8 flex items-center justify-center group-hover:bg-[#FF4D2D]/5 transition-colors relative overflow-hidden">
                            <iconify-icon icon="lucide:ice-cream" class="text-6xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors group-hover:scale-110 transition-transform"></iconify-icon>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <iconify-icon icon="lucide:arrow-right" class="text-[#FF4D2D]"></iconify-icon>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Desserts</h3>
                    </a>
                </div>
            </div>
        </section>

        <!-- Featured Restaurants -->
        <section class="py-24">
            <div class="container mx-auto px-6">
                <div class="flex items-center justify-between mb-12">
                    <h2 class="text-4xl font-extrabold text-[#111111]">Featured Restaurants</h2>
                    <a href="restaurants.php" class="text-[#FF4D2D] font-bold flex items-center gap-2 group">
                        Explore all
                        <iconify-icon icon="lucide:arrow-right" class="group-hover:translate-x-1 transition-transform"></iconify-icon>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <!-- Restaurant Card 1 -->
                    <div class="group cursor-pointer">
                        <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                            <img src="https://images.unsplash.com/photo-1514326640560-7d063ef2aed5?auto=format&fit=crop&q=80&w=800" alt="The Burger Co" class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute top-6 right-6 px-3 py-1.5 bg-white/90 backdrop-blur-md rounded-full text-xs font-extrabold text-[#111111] shadow-lg">
                                20-30 min
                            </div>
                            <div class="absolute bottom-6 left-6">
                                <div class="px-4 py-2 bg-[#FFB300] text-[#111111] rounded-xl text-sm font-extrabold shadow-lg">
                                    FLAT 20% OFF
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">The Burger Co.</h3>
                                <div class="flex items-center gap-1 px-2 py-1 bg-green-50 text-green-600 rounded-lg text-sm font-bold">
                                    <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                    4.5
                                </div>
                            </div>
                            <p class="text-gray-500 font-medium">Burgers, Beverages, Desserts • $20 for two</p>
                        </div>
                    </div>

                    <!-- Restaurant Card 2 -->
                    <div class="group cursor-pointer">
                        <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&q=80&w=800" alt="Pizza Paradiso" class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute top-6 right-6 px-3 py-1.5 bg-white/90 backdrop-blur-md rounded-full text-xs font-extrabold text-[#111111] shadow-lg">
                                25-35 min
                            </div>
                            <div class="absolute bottom-6 left-6">
                                <div class="px-4 py-2 bg-[#FF4D2D] text-white rounded-xl text-sm font-extrabold shadow-lg">
                                    BUY 1 GET 1
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Pizza Paradiso</h3>
                                <div class="flex items-center gap-1 px-2 py-1 bg-green-50 text-green-600 rounded-lg text-sm font-bold">
                                    <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                    4.8
                                </div>
                            </div>
                            <p class="text-gray-500 font-medium">Italian, Pizzas, Pasta • $30 for two</p>
                        </div>
                    </div>

                    <!-- Restaurant Card 3 -->
                    <div class="group cursor-pointer">
                        <div class="relative mb-6 rounded-[2.5rem] overflow-hidden shadow-lg group-hover:shadow-2xl transition-all duration-500">
                            <img src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&q=80&w=800" alt="Sushi Zen" class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute top-6 right-6 px-3 py-1.5 bg-white/90 backdrop-blur-md rounded-full text-xs font-extrabold text-[#111111] shadow-lg">
                                30-45 min
                            </div>
                            <div class="absolute bottom-6 left-6">
                                <div class="px-4 py-2 bg-[#111111] text-white rounded-xl text-sm font-extrabold shadow-lg">
                                    PREMIUM
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-extrabold text-[#111111] group-hover:text-[#FF4D2D] transition-colors">Sushi Zen</h3>
                                <div class="flex items-center gap-1 px-2 py-1 bg-green-50 text-green-600 rounded-lg text-sm font-bold">
                                    <iconify-icon icon="lucide:star" class="text-xs"></iconify-icon>
                                    4.9
                                </div>
                            </div>
                            <p class="text-gray-500 font-medium">Japanese, Sushi, Ramen • $50 for two</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA App Section -->
        <section class="py-24 bg-[#111111] overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-[#FF4D2D] rounded-full blur-[100px]"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#FFB300] rounded-full blur-[100px]"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    <div class="space-y-8">
                        <h2 class="text-5xl font-extrabold text-white leading-tight">
                            Food delivery in your pocket. <span class="text-[#FF4D2D]">Download BiteDash App.</span>
                        </h2>
                        <p class="text-gray-400 text-xl font-medium leading-relaxed">
                            Order from your favorite restaurants, track your delivery in real-time, and get exclusive offers only on the app.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="#" class="inline-block transition-transform hover:scale-105">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" class="h-14">
                            </a>
                            <a href="#" class="inline-block transition-transform hover:scale-105">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Play Store" class="h-14">
                            </a>
                        </div>
                    </div>
                    <div class="relative">
                        <!-- Mockup Placeholder -->
                        <div class="w-full max-w-sm mx-auto bg-gray-800 rounded-[3rem] p-4 border-8 border-gray-700 shadow-2xl relative">
                            <div class="bg-white rounded-[2.5rem] h-[600px] overflow-hidden relative">
                                <div class="bg-[#FF4D2D] p-6 text-white h-40">
                                    <div class="flex justify-between items-center mb-4">
                                        <iconify-icon icon="lucide:menu" class="text-2xl"></iconify-icon>
                                        <iconify-icon icon="lucide:user" class="text-2xl"></iconify-icon>
                                    </div>
                                    <h4 class="text-xl font-bold">Find the best food...</h4>
                                </div>
                                <div class="p-4 -mt-10 space-y-4">
                                    <div class="bg-white p-4 rounded-2xl shadow-lg border border-gray-100">
                                        <div class="flex items-center gap-3">
                                            <iconify-icon icon="lucide:search" class="text-gray-400"></iconify-icon>
                                            <div class="h-4 bg-gray-100 rounded w-full"></div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="h-32 bg-gray-50 rounded-2xl"></div>
                                        <div class="h-32 bg-gray-50 rounded-2xl"></div>
                                    </div>
                                    <div class="h-40 bg-gray-50 rounded-2xl"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Floating Badges -->
                        <div class="absolute -top-10 -right-10 md:right-0 bg-white p-6 rounded-3xl shadow-2xl animate-bounce-slow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center text-white">
                                    <iconify-icon icon="lucide:check" class="text-2xl"></iconify-icon>
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#111111]">Order Success</h4>
                                    <p class="text-xs font-bold text-gray-400">Arriving in 15m</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Simple scroll effect for header
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-xl', 'py-3');
                nav.classList.remove('py-4');
            } else {
                nav.classList.remove('shadow-xl', 'py-3');
                nav.classList.add('py-4');
            }
        });
    </script>
</body>
</html>
