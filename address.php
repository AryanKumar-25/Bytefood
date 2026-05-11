<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Address - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-12">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="flex items-center gap-4 mb-12">
                <a href="cart.php" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                    <iconify-icon icon="lucide:arrow-left" class="text-xl"></iconify-icon>
                </a>
                <h1 class="text-4xl font-extrabold text-[#111111]">Delivery Address</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <!-- Saved Address 1 -->
                <div class="p-8 rounded-[2.5rem] border-2 border-[#FF4D2D] bg-[#FF4D2D]/5 relative group cursor-pointer transition-all">
                    <div class="absolute top-6 right-6 w-8 h-8 bg-[#FF4D2D] rounded-full flex items-center justify-center text-white">
                        <iconify-icon icon="lucide:check" class="text-lg"></iconify-icon>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <iconify-icon icon="lucide:home" class="text-2xl text-[#FF4D2D]"></iconify-icon>
                            <h3 class="text-xl font-extrabold text-[#111111]">Home</h3>
                        </div>
                        <p class="text-gray-500 font-medium leading-relaxed">
                            Apt 402, Skyline Towers, 42nd St, New York, NY 10001
                        </p>
                        <p class="text-sm font-bold text-[#111111]">+1 (555) 000-1234</p>
                    </div>
                </div>

                <!-- Saved Address 2 -->
                <div class="p-8 rounded-[2.5rem] border-2 border-gray-100 bg-white hover:border-[#FF4D2D]/30 transition-all cursor-pointer relative group">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <iconify-icon icon="lucide:briefcase" class="text-2xl text-gray-400 group-hover:text-[#FF4D2D] transition-colors"></iconify-icon>
                            <h3 class="text-xl font-extrabold text-[#111111]">Office</h3>
                        </div>
                        <p class="text-gray-500 font-medium leading-relaxed">
                            Floor 12, Global Tech Center, Broadway, New York, NY 10012
                        </p>
                        <p class="text-sm font-bold text-[#111111]">+1 (555) 999-5678</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-extrabold text-[#111111]">Add New Address</h2>
                    <button class="text-[#FF4D2D] font-bold flex items-center gap-2 hover:underline">
                        <iconify-icon icon="lucide:crosshair"></iconify-icon>
                        Use Current Location
                    </button>
                </div>
                
                <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-widest px-2">Full Name</label>
                        <input type="text" placeholder="e.g. John Doe" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-widest px-2">Phone Number</label>
                        <input type="tel" placeholder="+1 (555) 000-0000" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-widest px-2">Street Address</label>
                        <input type="text" placeholder="Apt, Building, Street" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-widest px-2">City</label>
                        <input type="text" placeholder="New York" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-widest px-2">Zip Code</label>
                        <input type="text" placeholder="10001" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium">
                    </div>
                </form>
            </div>

            <div class="mt-12 flex justify-end">
                <a href="checkout.php" class="px-12 py-5 bg-[#FF4D2D] text-white font-extrabold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                    Deliver to this Address
                </a>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
