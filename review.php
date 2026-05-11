<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate your experience - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-24">
        <div class="container mx-auto px-6 max-w-2xl">
            <div class="text-center space-y-4 mb-16">
                <h1 class="text-5xl font-extrabold text-[#111111]">How was your meal?</h1>
                <p class="text-xl text-gray-500 font-medium">Your feedback helps us improve and rewards the restaurant.</p>
            </div>

            <div class="bg-white p-12 rounded-[3rem] border border-gray-100 shadow-sm space-y-12">
                <!-- Restaurant Rating -->
                <div class="text-center space-y-6">
                    <h3 class="text-2xl font-extrabold text-[#111111]">The Burger Co.</h3>
                    <div class="flex justify-center gap-4">
                        <button class="text-5xl text-gray-200 hover:text-[#FFB300] transition-colors star-btn" data-star="1"><iconify-icon icon="material-symbols:star"></iconify-icon></button>
                        <button class="text-5xl text-gray-200 hover:text-[#FFB300] transition-colors star-btn" data-star="2"><iconify-icon icon="material-symbols:star"></iconify-icon></button>
                        <button class="text-5xl text-gray-200 hover:text-[#FFB300] transition-colors star-btn" data-star="3"><iconify-icon icon="material-symbols:star"></iconify-icon></button>
                        <button class="text-5xl text-gray-200 hover:text-[#FFB300] transition-colors star-btn" data-star="4"><iconify-icon icon="material-symbols:star"></iconify-icon></button>
                        <button class="text-5xl text-gray-200 hover:text-[#FFB300] transition-colors star-btn" data-star="5"><iconify-icon icon="material-symbols:star"></iconify-icon></button>
                    </div>
                </div>

                <div class="h-px bg-gray-100"></div>

                <!-- Delivery Rating -->
                <div class="text-center space-y-6">
                    <h3 class="text-xl font-bold text-gray-400 uppercase tracking-widest">Rate Delivery Service</h3>
                    <div class="flex justify-center gap-8">
                        <button class="flex flex-col items-center gap-3 group">
                            <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center text-3xl group-hover:bg-red-50 group-hover:text-red-500 transition-all">
                                <iconify-icon icon="lucide:frown"></iconify-icon>
                            </div>
                            <span class="font-bold text-gray-400 group-hover:text-red-500 transition-colors">Bad</span>
                        </button>
                        <button class="flex flex-col items-center gap-3 group">
                            <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center text-3xl group-hover:bg-yellow-50 group-hover:text-yellow-500 transition-all">
                                <iconify-icon icon="lucide:meh"></iconify-icon>
                            </div>
                            <span class="font-bold text-gray-400 group-hover:text-yellow-500 transition-colors">Okay</span>
                        </button>
                        <button class="flex flex-col items-center gap-3 group">
                            <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center text-3xl group-hover:bg-green-50 group-hover:text-green-500 transition-all">
                                <iconify-icon icon="lucide:smile"></iconify-icon>
                            </div>
                            <span class="font-bold text-gray-400 group-hover:text-green-500 transition-colors">Great</span>
                        </button>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-[#111111]">Write a review</h3>
                    <textarea rows="4" placeholder="Share your thoughts on the food and service..." class="w-full p-6 bg-gray-50 border border-gray-100 rounded-3xl focus:outline-none focus:border-[#FF4D2D] transition-all font-medium"></textarea>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-[#111111]">Add Photos</h3>
                    <button class="w-full py-8 border-2 border-dashed border-gray-200 rounded-3xl flex flex-col items-center gap-2 text-gray-400 hover:border-[#FF4D2D] hover:text-[#FF4D2D] transition-all group">
                        <iconify-icon icon="lucide:camera" class="text-3xl group-hover:scale-110 transition-transform"></iconify-icon>
                        <span class="font-bold">Upload Photos</span>
                    </button>
                </div>

                <button class="w-full py-5 bg-[#FF4D2D] text-white font-extrabold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                    Submit Review
                </button>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Simple star rating interaction
        const stars = document.querySelectorAll('.star-btn');
        stars.forEach(btn => {
            btn.addEventListener('click', () => {
                const rating = btn.dataset.star;
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('text-[#FFB300]');
                        s.classList.remove('text-gray-200');
                    } else {
                        s.classList.remove('text-[#FFB300]');
                        s.classList.add('text-gray-200');
                    }
                });
            });
        });
    </script>
</body>
</html>
