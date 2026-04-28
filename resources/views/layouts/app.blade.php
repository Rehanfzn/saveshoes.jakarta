<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Shoes - Premium Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<style>
    html {
        scroll-behavior: smooth;
    }
</style>

<body>
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-[1000px]">
        <div class="bg-blue-500/20 backdrop-blur-lg border border-blue-200/30 px-8 py-3 rounded-3xl shadow-[0_8px_32px_0_rgba(31,38,135,0.37)] flex justify-between items-center">
            <div class="hidden md:block">
                <span class="text-sm font-black tracking-tighter text-gray-800 uppercase">
                    Saveshoes <span class="text-cyan-500">Jakarta</span>
                </span>
            </div>

            <div class="flex items-center space-x-2 md:space-x-6 text-sm font-medium">
                <a href="#home" class="text-black/70 hover:text-cyan-500 transition-all px-2 py-1">Home</a>
                <a href="#layanan" class="text-black/70 hover:text-cyan-500 transition-all px-2 py-1">Layanan</a>
                <a href="#tech-stack" class="text-black/70 hover:text-cyan-500 transition-all px-2 py-1">Tentang</a>
                <a href="#projects" class="text-black/70 hover:text-cyan-500 transition-all px-2 py-1">Promo</a>
                <a href="#contact" class="flex items-center justify-center bg-cyan-500 text-white px-5 py-1.5 rounded-full text-xs font-bold hover:bg-black hover:scale-105 transition-all shadow-lg shadow-cyan-500/20">
                    Contact
                </a>
            </div>

        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
<footer class="bg-gray-800 text-gray-400 text-center py-6 mt-20">
    &copy; 2024 Save Shoes. All rights reserved.

</html>