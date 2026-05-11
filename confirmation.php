<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed! - BiteDash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
</head>
<body class="bg-[#FDFDFD]">

    <?php include 'header.php'; ?>

    <main class="py-24">
        <div class="container mx-auto px-6 text-center max-w-2xl">
            <div class="w-32 h-32 bg-green-500 rounded-[2.5rem] flex items-center justify-center text-white mx-auto mb-10 shadow-2xl shadow-green-500/30 animate-fade-in">
                <iconify-icon icon="lucide:check-circle" class="text-7xl"></iconify-icon>
            </div>
            
            <h1 class="text-5xl font-extrabold text-[#111111] mb-6 animate-fade-in stagger-1">Order Confirmed!</h1>
            <p class="text-xl text-gray-500 font-medium mb-12 animate-fade-in stagger-2">
                Hooray! Your order from <span class="text-[#111111] font-bold">The Burger Co.</span> has been placed and is being prepared with love.
            </p>

            <div class="bg-white p-8 rounded-[3rem] border border-gray-100 shadow-sm mb-12 animate-fade-in stagger-3">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-6">
                    <div class="text-left">
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Order ID</p>
                        <h4 class="text-xl font-extrabold text-[#111111]">#BD-8902341</h4>
                    </div>
                    <div class="h-12 w-px bg-gray-100 hidden sm:block"></div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Estimated Arrival</p>
                        <h4 class="text-xl font-extrabold text-[#FF4D2D]">25 Minutes</h4>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in stagger-3">
                <a href="track.php" class="px-10 py-5 bg-[#FF4D2D] text-white font-extrabold rounded-2xl shadow-xl shadow-[#FF4D2D]/30 hover:shadow-2xl hover:translate-y-[-2px] transition-all active:scale-95 text-lg">
                    Track Order
                </a>
                <a href="index.php" class="px-10 py-5 bg-white border border-gray-200 text-[#111111] font-extrabold rounded-2xl hover:bg-gray-50 transition-all text-lg">
                    Back to Home
                </a>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Trigger confetti on load
        window.addEventListener('load', () => {
            confetti({
                particleCount: 150,
                spread: 70,
                origin: { y: 0.6 },
                colors: ['#FF4D2D', '#FFB300', '#111111']
            });
        });
    </script>
</body>
</html>
