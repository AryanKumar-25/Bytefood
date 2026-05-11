<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Status & Info -->
                <div class="lg:col-span-1 space-y-8">
                    <div class="bg-white p-8 rounded-[3rem] border border-gray-100 shadow-sm space-y-8">
                        <div>
                            <h1 class="text-3xl font-extrabold text-[#111111] mb-2">Tracking Order</h1>
                            <p class="text-gray-500 font-bold">Arriving in <span class="text-[#FF4D2D]">18 mins</span></p>
                        </div>

                        <!-- Progress Steps -->
                        <div class="space-y-8 relative">
                            <div class="absolute left-6 top-2 bottom-2 w-1 bg-gray-100 rounded-full"></div>
                            
                            <div class="flex items-start gap-6 relative z-10">
                                <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-500/20">
                                    <iconify-icon icon="lucide:check" class="text-2xl"></iconify-icon>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-[#111111]">Order Received</h4>
                                    <p class="text-sm font-medium text-gray-500">12:30 PM</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-6 relative z-10">
                                <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-500/20">
                                    <iconify-icon icon="lucide:utensils" class="text-2xl"></iconify-icon>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-[#111111]">Kitchen is preparing</h4>
                                    <p class="text-sm font-medium text-gray-500">12:35 PM</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-6 relative z-10">
                                <div class="w-12 h-12 bg-[#FF4D2D] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-[#FF4D2D]/20 animate-pulse">
                                    <iconify-icon icon="lucide:bike" class="text-2xl"></iconify-icon>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-[#111111]">Out for delivery</h4>
                                    <p class="text-sm font-bold text-[#FF4D2D]">On the way</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-6 relative z-10">
                                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
                                    <iconify-icon icon="lucide:home" class="text-2xl"></iconify-icon>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-gray-400">Delivered</h4>
                                    <p class="text-sm font-medium text-gray-300">Expected 12:55 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Driver Card -->
                    <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm flex items-center gap-4">
                        <img src="https://i.pravatar.cc/100?u=4" class="w-16 h-16 rounded-2xl object-cover" alt="Driver">
                        <div class="flex-1">
                            <h4 class="font-extrabold text-[#111111]">Alex Johnson</h4>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Your Delivery Hero</p>
                        </div>
                        <div class="flex gap-2">
                            <button class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-[#FF4D2D] hover:bg-[#FF4D2D] hover:text-white transition-all">
                                <iconify-icon icon="lucide:phone" class="text-xl"></iconify-icon>
                            </button>
                            <button class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-[#FF4D2D] hover:bg-[#FF4D2D] hover:text-white transition-all">
                                <iconify-icon icon="lucide:message-circle" class="text-xl"></iconify-icon>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Map Placeholder -->
                <div class="lg:col-span-2 relative h-[600px] lg:h-auto rounded-[3rem] overflow-hidden border border-gray-100 shadow-sm">
                    <div class="absolute inset-0 bg-gray-200 flex items-center justify-center">
                        <div class="text-center space-y-4">
                            <iconify-icon icon="lucide:map" class="text-6xl text-gray-400"></iconify-icon>
                            <p class="text-gray-500 font-bold">Live Tracking Map Integration</p>
                        </div>
                    </div>
                    <!-- Mock Map Elements -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                         <div class="relative">
                            <iconify-icon icon="lucide:bike" class="text-4xl text-[#FF4D2D] absolute -top-10 -left-10 drop-shadow-xl animate-bounce"></iconify-icon>
                            <div class="w-4 h-4 bg-[#FF4D2D] rounded-full animate-ping"></div>
                         </div>
                    </div>
                    
                    <div class="absolute bottom-8 right-8 space-y-3">
                        <button class="w-14 h-14 bg-white rounded-2xl shadow-xl flex items-center justify-center text-gray-600 hover:text-[#FF4D2D] transition-all">
                            <iconify-icon icon="lucide:plus" class="text-2xl"></iconify-icon>
                        </button>
                        <button class="w-14 h-14 bg-white rounded-2xl shadow-xl flex items-center justify-center text-gray-600 hover:text-[#FF4D2D] transition-all">
                            <iconify-icon icon="lucide:minus" class="text-2xl"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
