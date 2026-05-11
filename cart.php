<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-12">
        <div class="container mx-auto px-6">
            <h1 class="text-4xl font-extrabold text-[#111111] mb-12">My Cart <span class="text-gray-400 font-medium">(3 items)</span></h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-sm">
                        <div class="p-8 border-b border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center">
                                    <iconify-icon icon="lucide:utensils" class="text-2xl text-[#FF4D2D]"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#111111]">Ordering from The Burger Co.</h3>
                                    <p class="text-sm font-medium text-gray-400">Times Square, NY</p>
                                </div>
                            </div>
                            <button class="text-[#FF4D2D] font-bold text-sm hover:underline">Change</button>
                        </div>

                        <div class="p-8 space-y-8">
                            <!-- Item 1 -->
                            <div class="flex flex-col sm:flex-row items-center gap-6">
                                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=200" alt="Item" class="w-24 h-24 rounded-2xl object-cover shadow-md">
                                <div class="flex-1 space-y-1 text-center sm:text-left">
                                    <h4 class="text-xl font-extrabold text-[#111111]">Classic Cheeseburger</h4>
                                    <p class="text-sm font-medium text-gray-500">Extra cheese, No pickles</p>
                                    <div class="text-lg font-extrabold text-[#FF4D2D]">$12.99</div>
                                </div>
                                <div class="flex items-center gap-4 bg-gray-50 p-2 rounded-2xl border border-gray-100">
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:minus"></iconify-icon></button>
                                    <span class="font-extrabold text-[#111111] w-6 text-center">1</span>
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:plus"></iconify-icon></button>
                                </div>
                                <button class="p-3 text-gray-300 hover:text-red-500 transition-colors"><iconify-icon icon="lucide:trash-2" class="text-xl"></iconify-icon></button>
                            </div>

                            <!-- Item 2 -->
                            <div class="flex flex-col sm:flex-row items-center gap-6">
                                <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&q=80&w=200" alt="Item" class="w-24 h-24 rounded-2xl object-cover shadow-md">
                                <div class="flex-1 space-y-1 text-center sm:text-left">
                                    <h4 class="text-xl font-extrabold text-[#111111]">Texas Jalapeño Blaze</h4>
                                    <p class="text-sm font-medium text-gray-500">Medium Spicy</p>
                                    <div class="text-lg font-extrabold text-[#FF4D2D]">$14.99</div>
                                </div>
                                <div class="flex items-center gap-4 bg-gray-50 p-2 rounded-2xl border border-gray-100">
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:minus"></iconify-icon></button>
                                    <span class="font-extrabold text-[#111111] w-6 text-center">1</span>
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:plus"></iconify-icon></button>
                                </div>
                                <button class="p-3 text-gray-300 hover:text-red-500 transition-colors"><iconify-icon icon="lucide:trash-2" class="text-xl"></iconify-icon></button>
                            </div>

                            <!-- Item 3 -->
                            <div class="flex flex-col sm:flex-row items-center gap-6">
                                <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&q=80&w=200" alt="Item" class="w-24 h-24 rounded-2xl object-cover shadow-md">
                                <div class="flex-1 space-y-1 text-center sm:text-left">
                                    <h4 class="text-xl font-extrabold text-[#111111]">Coke Zero (500ml)</h4>
                                    <p class="text-sm font-medium text-gray-500">Chilled</p>
                                    <div class="text-lg font-extrabold text-[#FF4D2D]">$2.99</div>
                                </div>
                                <div class="flex items-center gap-4 bg-gray-50 p-2 rounded-2xl border border-gray-100">
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:minus"></iconify-icon></button>
                                    <span class="font-extrabold text-[#111111] w-6 text-center">1</span>
                                    <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[#FF4D2D] hover:border-[#FF4D2D] transition-all"><iconify-icon icon="lucide:plus"></iconify-icon></button>
                                </div>
                                <button class="p-3 text-gray-300 hover:text-red-500 transition-colors"><iconify-icon icon="lucide:trash-2" class="text-xl"></iconify-icon></button>
                            </div>
                        </div>

                        <div class="p-8 bg-gray-50 flex items-center gap-6">
                            <iconify-icon icon="lucide:message-square" class="text-2xl text-gray-400"></iconify-icon>
                            <input type="text" placeholder="Add a note (e.g. No onions, please)" class="flex-1 bg-transparent border-none focus:ring-0 font-medium text-gray-600 placeholder-gray-400">
                        </div>
                    </div>

                    <div class="bg-[#FFB300]/10 p-8 rounded-[2.5rem] border border-[#FFB300]/20 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <iconify-icon icon="lucide:percent" class="text-3xl text-[#FFB300]"></iconify-icon>
                            <div>
                                <h4 class="font-extrabold text-[#111111]">Apply Coupon</h4>
                                <p class="text-sm font-medium text-gray-500">You have 3 coupons available</p>
                            </div>
                        </div>
                        <button class="px-6 py-3 bg-white text-[#111111] font-extrabold rounded-2xl shadow-sm hover:shadow-md transition-all">Select</button>
                    </div>
                </div>

                <!-- Summary -->
                <div class="space-y-8">
                    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm space-y-6">
                        <h3 class="text-2xl font-extrabold text-[#111111]">Bill Summary</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between font-medium text-gray-500">
                                <span>Item Total</span>
                                <span class="text-[#111111] font-bold">$30.97</span>
                            </div>
                            <div class="flex justify-between font-medium text-gray-500">
                                <span>Delivery Fee</span>
                                <span class="text-green-500 font-bold">FREE</span>
                            </div>
                            <div class="flex justify-between font-medium text-gray-500">
                                <span>Tax & Charges</span>
                                <span class="text-[#111111] font-bold">$2.50</span>
                            </div>
                            <div class="flex justify-between font-medium text-gray-500">
                                <span>Platform Fee</span>
                                <span class="text-[#111111] font-bold">$1.00</span>
                            </div>
                        </div>
                        <div class="h-px bg-gray-100"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-extrabold text-[#111111]">Grand Total</span>
                            <span class="text-3xl font-extrabold text-[#FF4D2D]">$34.47</span>
                        </div>
                        
                        <a href="address.php" class="block w-full py-5 bg-[#FF4D2D] text-white text-center font-extrabold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                            Proceed to Checkout
                        </a>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-[#FF4D2D]/10 rounded-xl flex items-center justify-center text-[#FF4D2D]">
                                <iconify-icon icon="lucide:shield-check" class="text-2xl"></iconify-icon>
                            </div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest leading-relaxed">
                                100% Safe and Secure Payments. Genuine food from verified restaurants.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
