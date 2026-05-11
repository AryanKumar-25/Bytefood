<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-12">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="flex items-center gap-4 mb-12">
                <a href="address.php" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                    <iconify-icon icon="lucide:arrow-left" class="text-xl"></iconify-icon>
                </a>
                <h1 class="text-4xl font-extrabold text-[#111111]">Payment Method</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 space-y-6">
                    <!-- Payment Options -->
                    <div class="space-y-4">
                        <div class="p-8 rounded-[2.5rem] border-2 border-[#FF4D2D] bg-[#FF4D2D]/5 flex items-center justify-between cursor-pointer group transition-all">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-12 bg-white rounded-xl border border-gray-100 flex items-center justify-center shadow-sm">
                                    <iconify-icon icon="logos:visa" class="text-3xl"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-xl font-extrabold text-[#111111]">Visa Card</h3>
                                    <p class="text-sm font-medium text-gray-500">•••• •••• •••• 4242</p>
                                </div>
                            </div>
                            <div class="w-8 h-8 bg-[#FF4D2D] rounded-full flex items-center justify-center text-white">
                                <iconify-icon icon="lucide:check" class="text-lg"></iconify-icon>
                            </div>
                        </div>

                        <div class="p-8 rounded-[2.5rem] border-2 border-gray-100 bg-white flex items-center justify-between cursor-pointer group hover:border-[#FF4D2D]/30 transition-all">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-12 bg-white rounded-xl border border-gray-100 flex items-center justify-center shadow-sm">
                                    <iconify-icon icon="logos:mastercard" class="text-3xl"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-xl font-extrabold text-[#111111]">Mastercard</h3>
                                    <p class="text-sm font-medium text-gray-500">•••• •••• •••• 8888</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-8 rounded-[2.5rem] border-2 border-gray-100 bg-white flex items-center justify-between cursor-pointer group hover:border-[#FF4D2D]/30 transition-all">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-12 bg-white rounded-xl border border-gray-100 flex items-center justify-center shadow-sm">
                                    <iconify-icon icon="logos:apple-pay" class="text-4xl"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-xl font-extrabold text-[#111111]">Apple Pay</h3>
                                    <p class="text-sm font-medium text-gray-500">Fast and Secure</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-8 rounded-[2.5rem] border-2 border-gray-100 bg-white flex items-center justify-between cursor-pointer group hover:border-[#FF4D2D]/30 transition-all">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-12 bg-white rounded-xl border border-gray-100 flex items-center justify-center shadow-sm">
                                    <iconify-icon icon="lucide:banknote" class="text-2xl text-gray-400"></iconify-icon>
                                </div>
                                <div>
                                    <h3 class="text-xl font-extrabold text-[#111111]">Cash on Delivery</h3>
                                    <p class="text-sm font-medium text-gray-500">Pay when you receive</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="w-full p-6 border-2 border-dashed border-gray-200 rounded-[2.5rem] text-gray-400 font-extrabold flex items-center justify-center gap-3 hover:border-[#FF4D2D] hover:text-[#FF4D2D] transition-all group">
                        <iconify-icon icon="lucide:plus-circle" class="text-2xl group-hover:scale-110 transition-transform"></iconify-icon>
                        Add New Payment Method
                    </button>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm space-y-6">
                        <h3 class="text-2xl font-extrabold text-[#111111]">Order Summary</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm font-medium text-gray-500">
                                <span>3 Items Total</span>
                                <span class="text-[#111111] font-bold">$30.97</span>
                            </div>
                            <div class="flex justify-between text-sm font-medium text-gray-500">
                                <span>Total Tax</span>
                                <span class="text-[#111111] font-bold">$3.50</span>
                            </div>
                        </div>
                        <div class="h-px bg-gray-100"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-extrabold text-[#111111]">To Pay</span>
                            <span class="text-3xl font-extrabold text-[#FF4D2D]">$34.47</span>
                        </div>
                        <a href="confirmation.php" class="block w-full py-5 bg-[#FF4D2D] text-white text-center font-extrabold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                            Pay $34.47
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
