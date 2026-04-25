<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout — Nikalua Cafe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50:  '#FAF0E6',
                            100: '#F0E0C8',
                            200: '#E8D5B5',
                            300: '#D4B896',
                            400: '#C4813A',
                            500: '#9B5E3B',
                            600: '#6B3522',
                            700: '#3D1A00',
                            800: '#2A1200',
                            900: '#1C0A00',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans:  ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="bg-coffee-50 text-coffee-800 font-sans antialiased min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-coffee-900/95 backdrop-blur-md border-b border-coffee-400/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-coffee-400 hover:text-coffee-300 transition-colors duration-200">
                    <span class="text-2xl leading-none">☕</span>
                    <span class="font-serif text-xl font-bold tracking-wide">Nikalua</span>
                </a>
                <a href="{{ route('cart.index') }}" class="text-coffee-100/70 hover:text-coffee-400 text-sm font-medium transition-colors duration-200 flex items-center gap-1.5">
                    <i class="bi bi-bag text-lg"></i>
                    <span class="hidden sm:inline">Keranjang</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

            <div class="mb-8">
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-coffee-900">Checkout</h1>
                <p class="text-coffee-500 mt-2 text-sm md:text-base">Lengkapi detail pesananmu dan nikmati kopi premium dari Nikalua.</p>
            </div>

            <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                @csrf

                {{-- LEFT SIDE --}}
                <div class="lg:col-span-7 space-y-6">

                    {{-- Customer Information --}}
                    <section class="bg-white rounded-xl shadow-sm border border-coffee-100 p-5 md:p-7">
                        <h2 class="font-serif text-lg md:text-xl font-bold text-coffee-900 mb-5 flex items-center gap-2">
                            <i class="bi bi-person-fill text-coffee-500"></i>
                            Informasi Pelanggan
                        </h2>

                        <div class="space-y-4">
                            {{-- Name --}}
                            <div>
                                <label for="shipping_name" class="block text-sm font-semibold text-coffee-800 mb-1.5">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="shipping_name"
                                       name="shipping_name"
                                       value="{{ old('shipping_name', auth()->user()->name ?? '') }}"
                                       placeholder="Masukkan nama penerima"
                                       class="w-full rounded-lg border border-coffee-200 bg-coffee-50/40 px-4 py-2.5 text-sm text-coffee-900 placeholder-coffee-300 focus:border-coffee-500 focus:ring-2 focus:ring-coffee-500/20 outline-none transition duration-200 @error('shipping_name') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
                                @error('shipping_name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label for="shipping_phone" class="block text-sm font-semibold text-coffee-800 mb-1.5">
                                    Nomor Telepon <span class
