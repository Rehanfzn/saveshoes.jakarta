@extends('layouts.app')

@section('content')
<section id="home" class="relative bg-blue-100 py-20 min-h-[600px] flex items-center overflow-hidden">

    <div class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 flex flex-col gap-6 z-10">
        <a href="#" class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110" title="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
        </a>
        <a href="#" class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110" title="Facebook">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
            </svg>
        </a>
        <a href="#" class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110" title="WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-10.6 8.38 8.38 0 0 1 3.8.9L21 3z"></path>
            </svg>
        </a>
    </div>

    <div class="max-w-6xl mx-auto px-4 w-full flex flex-col items-center text-center">
        <div class="md:w-2/3">
            <h2 class="text-4xl md:text-6xl font-black text-gray-900 leading-tight mb-4">
                CLEAN STEPS,<br><span class="text-blue-600">FRESH LOOK.</span>
            </h2>
            <p class="text-gray-600 text-lg mb-8">
                Manjakan sepatumu dengan perawatan premium di Save Shoes. Dari Deep Clean hingga Repaint, kami buat sepatumu seperti baru lagi.
            </p>
            <div class="flex justify-center">
                <a href="https://wa.me/your-number" class="bg-blue-300 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-blue-700 transition">
                    Laundry sekarang
                </a>
            </div>
        </div>
    </div>

</section>

<section id="layanan" class="py-20 bg-blue">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h3 class="text-3xl font-bold mb-12">Layanan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="group relative overflow-hidden rounded-xl bg-gray-200 aspect-video">
                <div class="absolute inset-0 flex items-center justify-center font-bold text-white z-10 opacity-0 group-hover:opacity-100 transition bg-black/40">
                    DEEP CLEANING RESULT
                </div>
                <div class="w-full h-full bg-slate-300"></div>
            </div>
            <div class="group relative overflow-hidden rounded-xl bg-gray-200 aspect-video">
                <div class="absolute inset-0 flex items-center justify-center font-bold text-white z-10 opacity-0 group-hover:opacity-100 transition bg-black/40">
                    UNYELLOWING RESULT
                </div>
                <div class="w-full h-full bg-slate-400"></div>
            </div>
        </div>
    </div>
</section>
@endsection