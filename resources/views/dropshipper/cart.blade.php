<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - GrosirHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#f97316',
                        'primary-dark': '#ea580c',
                        'primary-light': '#fed7aa',
                    },
                    fontFamily: {
                        'display': ['Archivo', 'sans-serif'],
                        'body': ['Work Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Work Sans', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Archivo', sans-serif;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.4s ease-out;
        }

        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }

        .animate-scale-in {
            animation: scaleIn 0.3s ease-out;
        }

        /* Cart item stagger animation */
        .cart-item:nth-child(1) { animation-delay: 0s; }
        .cart-item:nth-child(2) { animation-delay: 0.05s; }
        .cart-item:nth-child(3) { animation-delay: 0.1s; }
        .cart-item:nth-child(4) { animation-delay: 0.15s; }

        /* Cart item hover effect */
        .cart-item {
            transition: all 0.2s ease;
        }

        .cart-item:hover {
            background-color: #fffbf5;
        }

        /* Custom number input */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Quantity button hover */
        .qty-btn {
            transition: all 0.2s ease;
        }

        .qty-btn:hover {
            background-color: #f97316;
            color: white;
            transform: scale(1.1);
        }

        .qty-btn:active {
            transform: scale(0.95);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Smooth transitions */
        * {
            transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        /* Checkbox custom style */
        .cart-checkbox:checked {
            background-color: #f97316;
            border-color: #f97316;
        }

        /* Sticky summary card on scroll */
        .sticky-summary {
            position: sticky;
            top: 88px;
        }

        /* Product image hover zoom */
        .product-img-container {
            overflow: hidden;
            border-radius: 0.75rem;
        }

        .product-img {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-img-container:hover .product-img {
            transform: scale(1.08);
        }

        /* Price highlight animation */
        @keyframes priceHighlight {
            0%, 100% { 
                background-color: transparent;
            }
            50% { 
                background-color: #fed7aa;
            }
        }

        .price-updated {
            animation: priceHighlight 0.6s ease-out;
        }

        /* Floating checkout button on mobile */
        @media (max-width: 768px) {
            .mobile-checkout-bar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                border-top: 2px solid #fed7aa;
                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
                z-index: 50;
            }
        }

        /* Remove button hover */
        .remove-btn {
            transition: all 0.2s ease;
        }

        .remove-btn:hover {
            color: #dc2626;
            transform: rotate(90deg);
        }

        /* Promo code input glow */
        .promo-input:focus {
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        /* Save for later animation */
        .save-later-btn:hover {
            transform: translateX(4px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Top Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('dropshipper.dashboard') }}" class="text-2xl font-bold text-primary font-display">GrosirHub</a>
                </div>

                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('dropshipper.dashboard') }}" class="text-gray-700 hover:text-primary font-medium {{ request()->routeIs('dropshipper.dashboard') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : '' }}">Beranda</a>
                    <a href="{{ route('dropshipper.catalog') }}" class="{{ request()->routeIs('dropshipper.catalog') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : 'text-gray-700 hover:text-primary' }} font-medium">Produk</a>
                    <a href="{{ route('dropshipper.orders') }}" class="text-gray-700 hover:text-primary font-medium {{ request()->routeIs('dropshipper.orders') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : '' }}">Pesanan</a>
                    <a href="{{ route('dropshipper.order-history') }}" class="text-gray-700 hover:text-primary font-medium {{ request()->routeIs('dropshipper.order-history') ? 'text-primary font-semibold border-b-2 border-primary pb-1' : '' }}">Riwayat</a>
                </div>

                <!-- Right Section -->
                <div class="flex items-center space-x-4">
                    <!-- Icons -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('dropshipper.cart') }}" class="text-gray-700 hover:text-primary relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                            @endif
                        </a>
                        <div class="relative group">
                            <button class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-semibold cursor-pointer">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
                            </button>
                            <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 animate-slide-down">
                                <a href="{{ route('dropshipper.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profil Saya</a>
                                <a href="{{ route('dropshipper.profile') }}"class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Pengaturan Akun</a>
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 pb-32 md:pb-8">
        <!-- Page Header -->
        <div class="mb-6 animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 font-display">Keranjang Belanja</h1>
                    <p class="text-gray-600">{{ $cart ? $cart->items->count() : 0 }} produk siap untuk checkout</p>
                </div>
                <a href="{{ route('dropshipper.catalog') }}" class="hidden md:flex items-center gap-2 text-primary hover:text-primary-dark font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    
                    Lanjut Belanja
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Cart Items Section -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Select All Header -->
                <div class="bg-white rounded-xl shadow-sm p-4 flex items-center justify-between animate-slide-up">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" class="cart-checkbox w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary cursor-pointer" checked>
                        <span class="font-semibold text-gray-900">Pilih Semua ({{ $cart ? $cart->items->count() : 0 }} produk)</span>
                    </label>
                    <button class="text-red-600 hover:text-red-700 font-medium text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Dipilih
                    </button>
                </div>
                
                @if($cart && $cart->items->count())
                    @foreach($cart->items as $item)
                        <div class="cart-item bg-white rounded-xl shadow-sm p-4 md:p-6 animate-slide-up" data-item-id="{{ $item->id }}">
                            <div class="flex gap-4">
                                <!-- Checkbox -->
                                <div class="flex-shrink-0 pt-1">
                                    <input type="checkbox" class="cart-checkbox w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary cursor-pointer item-checkbox" checked data-item-id="{{ $item->id }}">
                                </div>

                                <!-- Product Image -->
                                <div class="product-img-container w-24 h-24 md:w-32 md:h-32 flex-shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             alt="{{ $item->product->name }}"
                                             class="product-img w-full h-full object-cover rounded-xl">
                                    @else
                                        <div class="product-img w-full h-full bg-gradient-to-br from-blue-100 via-cyan-100 to-teal-100 rounded-xl"></div>
                                    @endif
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-4 mb-3">
                                        <div class="flex-1">
                                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight">{{ $item->product->name }}</h3>
                                            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600 mb-3">
                                                @if($item->product->category)
                                                    <span class="flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{ $item->product->category->name }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                                Min. order: {{ $item->product->min_order ?? 1 }} pcs
                                            </div>
                                        </div>
                                        <button class="remove-btn text-gray-400 hover:text-red-600 p-2 remove-item-btn" data-item-id="{{ $item->id }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Price and Quantity -->
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                        <div class="flex items-center gap-4">
                                            <!-- Quantity Selector -->
                                            <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden">
                                                <button class="qty-btn qty-decrease px-3 py-2 bg-gray-50 hover:bg-primary hover:text-white font-bold text-gray-700" data-item-id="{{ $item->id }}" data-min="{{ $item->product->min_order ?? 1 }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                    </svg>
                                                </button>
                                                <input type="number" 
                                                       value="{{ $item->quantity }}" 
                                                       min="{{ $item->product->min_order ?? 1 }}" 
                                                       class="qty-input w-16 text-center py-2 font-semibold text-gray-900 focus:outline-none" 
                                                       data-item-id="{{ $item->id }}"
                                                       data-price="{{ $item->price }}"
                                                       data-min="{{ $item->product->min_order ?? 1 }}">
                                                <button class="qty-btn qty-increase px-3 py-2 bg-gray-50 hover:bg-primary hover:text-white font-bold text-gray-700" data-item-id="{{ $item->id }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Price per Unit -->
                                            <div>
                                                @if($item->product->discount > 0)
                                                    @php
                                                        $originalPrice = $item->price / (1 - $item->product->discount / 100);
                                                    @endphp
                                                    <div class="text-xs text-gray-500 line-through">Rp {{ number_format($originalPrice, 0, ',', '.') }}</div>
                                                @endif
                                                <div class="text-sm font-semibold text-gray-700">Rp {{ number_format($item->price, 0, ',', '.') }}<span class="text-gray-500">/pcs</span></div>
                                            </div>
                                        </div>

                                        <!-- Total Price -->
                                        <div class="text-right">
                                            <div class="text-sm text-gray-600 mb-1">Total Harga</div>
                                            <div class="text-2xl font-bold text-primary font-display item-total" data-item-id="{{ $item->id }}">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                            @if($item->product->discount > 0)
                                                @php
                                                    $saved = ($originalPrice - $item->price) * $item->quantity;
                                                @endphp
                                                <div class="text-xs text-green-600 font-medium mt-1">Hemat Rp {{ number_format($saved, 0, ',', '.') }}</div>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <p class="text-gray-500 text-lg font-medium">Keranjang masih kosong</p>
                        <a href="{{ route('dropshipper.catalog') }}" class="inline-block mt-4 px-6 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-dark">
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky-summary space-y-4">
                    <!-- Discount Form -->
                    <div class="bg-white rounded-xl shadow-sm p-6 animate-scale-in">
                        <h3 class="font-bold text-gray-900 mb-4 font-display flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 5a3 3 0 015-2.236A3 3 0 0114.83 6H16a2 2 0 110 4h-5V9a1 1 0 10-2 0v1H4a2 2 0 110-4h1.17C5.06 5.687 5 5.35 5 5zm4 1V5a1 1 0 10-1 1h1zm3 0a1 1 0 10-1-1v1h1z" clip-rule="evenodd"></path>
                                <path d="M9 11H3v5a2 2 0 002 2h4v-7zM11 18h4a2 2 0 002-2v-5h-6v7z"></path>
                            </svg>
                            Diskon
                        </h3>
                        <div class="flex gap-2">
                            <input type="number" 
                                   id="discount-input" 
                                   placeholder="Masukkan % diskon" 
                                   min="0" 
                                   max="100" 
                                   value="{{ $cart->discount ?? 0 }}"
                                   class="flex-1 px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <button id="apply-discount-btn" class="px-6 py-2.5 bg-primary text-white rounded-lg font-semibold hover:bg-primary-dark whitespace-nowrap">
                                Terapkan
                            </button>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button class="discount-quick-btn inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200 cursor-pointer hover:bg-orange-100" data-discount="10">
                                10% OFF
                            </button>
                            <button class="discount-quick-btn inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200 cursor-pointer hover:bg-orange-100" data-discount="15">
                                15% OFF
                            </button>
                            <button class="discount-quick-btn inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200 cursor-pointer hover:bg-orange-100" data-discount="20">
                                20% OFF
                            </button>
                            @if($cart && $cart->discount > 0)
                                <button id="remove-discount-btn" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200 cursor-pointer hover:bg-red-100">
                                    Hapus Diskon
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white rounded-xl shadow-sm p-6 animate-scale-in">
                        <h3 class="font-bold text-gray-900 mb-6 font-display text-lg">Ringkasan Belanja</h3>
                        
                        <div class="space-y-4 mb-6">
                            @php
                                $totalQty = $cart?->items->sum('quantity') ?? 0;
                                $subtotal = $cart?->items->sum('subtotal') ?? 0;
                                $discount = $cart->discount ?? 0;
                                $discountAmount = $cart->discount_amount ?? 0;
                                $totalPrice = $cart->total ?? $subtotal;
                            @endphp

                            <div class="flex justify-between text-gray-700">
                                <span id="subtotal-label">Subtotal ({{ $cart?->items->count() ?? 0 }} produk)</span>
                                <span class="font-semibold" id="cart-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>

                            @if($discount > 0)
                                <div class="flex justify-between text-gray-700">
                                    <span class="text-green-600 font-medium">Diskon ({{ number_format($discount, 0) }}%)</span>
                                    <span class="font-semibold text-green-600" id="cart-discount">-Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                                </div>
                            @else
                                <div class="flex justify-between text-gray-700 hidden" id="discount-row">
                                    <span class="text-green-600 font-medium" id="discount-label">Diskon</span>
                                    <span class="font-semibold text-green-600" id="cart-discount">-Rp 0</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between text-gray-700">
                                <div class="flex items-center gap-1">
                                    <span>Biaya Pengiriman</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm text-gray-500">Dihitung di checkout</span>
                            </div>
                        </div>

                        <div class="border-t-2 border-gray-200 pt-4 mb-6">
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-gray-900 font-display">Total Bayar</span>
                                <div class="text-right">
                                    <div class="text-3xl font-bold text-primary font-display" id="cart-total">Rp {{ number_format($totalPrice, 0, ',', '.') }}</div>
                                    <div class="text-xs text-gray-500 mt-1" id="cart-summary-info">{{ $totalQty }} pcs • {{ $cart?->items->count() ?? 0 }} produk</div>
                                </div>
                            </div>
                        </div>

                        <form id="checkout-form" action="{{ route('dropshipper.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" id="checkout-btn" class="w-full bg-primary text-white py-4 rounded-xl font-bold text-lg hover:bg-primary-dark transition shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                                <span id="checkout-btn-text">Lanjut ke Pembayaran</span>
                            </button>
                        </form>
                        
                        <div class="mt-4 flex items-center justify-center gap-3 text-sm text-gray-600">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Transaksi Aman
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"></path>
                                </svg>
                                Pengiriman Cepat
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="bg-white rounded-xl shadow-sm p-6 animate-scale-in">
                        <h4 class="font-semibold text-gray-900 mb-3">Metode Pembayaran Tersedia</h4>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">BCA</span>
                            </div>
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">Mandiri</span>
                            </div>
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">BNI</span>
                            </div>
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">GoPay</span>
                            </div>
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">OVO</span>
                            </div>
                            <div class="border-2 border-gray-200 rounded-lg p-2 flex items-center justify-center hover:border-primary cursor-pointer transition">
                                <span class="text-xs font-semibold text-gray-700">DANA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Mobile Checkout Bar -->
    @if($cart && $cart->items->count())
    @php
        $mobileSubtotal = $cart->items->sum('subtotal');
        $mobileDiscount = $cart->discount ?? 0;
        $mobileDiscountAmount = $cart->discount_amount ?? 0;
        $mobileTotal = $cart->total ?? $mobileSubtotal;
    @endphp
    <div class="mobile-checkout-bar md:hidden p-4">
        <div class="flex items-center justify-between mb-3">
            <div>
                <div class="text-xs text-gray-600">Total</div>
                <div class="text-2xl font-bold text-primary font-display" id="mobile-cart-total">Rp {{ number_format($mobileTotal, 0, ',', '.') }}</div>
                @if($mobileDiscount > 0)
                    <div class="text-xs text-green-600">Diskon {{ number_format($mobileDiscount, 0) }}%</div>
                @endif
            </div>
            <form id="mobile-checkout-form" action="{{ route('dropshipper.checkout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" id="mobile-checkout-btn" class="px-8 py-3 bg-primary text-white rounded-xl font-bold hover:bg-primary-dark transition shadow-lg">
                    <span id="mobile-checkout-btn-text">Checkout</span>
                </button>
            </form>
        </div>
        <div class="text-xs text-center text-gray-500">{{ $totalQty }} pcs • {{ $cart->items->count() }} produk dipilih</div>
    </div>
    @endif

    <script>
        const csrfToken = '{{ csrf_token() }}';
        const updateCartItemUrl = '/dropshipper/api/cart/items/';
        const removeCartItemUrl = '/dropshipper/api/cart/items/';

        // Quantity decrease
        document.querySelectorAll('.qty-decrease').forEach(btn => {
            btn.addEventListener('click', async function() {
                const itemId = this.dataset.itemId;
                const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                const min = parseInt(input.dataset.min);
                const currentValue = parseInt(input.value);
                
                if (currentValue > min) {
                    input.value = currentValue - 1;
                    await updateCartItem(itemId, currentValue - 1);
                }
            });
        });

        // Quantity increase
        document.querySelectorAll('.qty-increase').forEach(btn => {
            btn.addEventListener('click', async function() {
                const itemId = this.dataset.itemId;
                const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                const currentValue = parseInt(input.value);
                
                input.value = currentValue + 1;
                await updateCartItem(itemId, currentValue + 1);
            });
        });

        // Quantity input change
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', async function() {
                const itemId = this.dataset.itemId;
                const min = parseInt(this.dataset.min);
                let quantity = parseInt(this.value);
                
                if (quantity < min) {
                    quantity = min;
                    this.value = min;
                }
                
                await updateCartItem(itemId, quantity);
            });
        });

        // Update cart item via API
        async function updateCartItem(itemId, quantity) {
            try {
                const url = updateCartItemUrl + itemId;
                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: quantity })
                });

                const result = await response.json();
                
                if (response.ok && result.status === 'success') {
                    // Update item total
                    const itemTotalEl = document.querySelector(`.item-total[data-item-id="${itemId}"]`);
                    const price = parseFloat(document.querySelector(`.qty-input[data-item-id="${itemId}"]`).dataset.price);
                    const newTotal = price * quantity;
                    
                    if (itemTotalEl) {
                        itemTotalEl.textContent = 'Rp ' + formatNumber(newTotal);
                        itemTotalEl.classList.add('price-updated');
                        setTimeout(() => {
                            itemTotalEl.classList.remove('price-updated');
                        }, 600);
                    }
                    
                    // Update summary immediately
                    updateSummary();
                    
                    // Reload page to update summary
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    alert(result.message || 'Gagal mengupdate quantity');
                    location.reload();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupdate quantity');
                location.reload();
            }
        }

        // Remove item
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                if (!confirm('Yakin ingin menghapus produk ini dari keranjang?')) {
                    return;
                }

                const itemId = this.dataset.itemId;
                const cartItem = this.closest('.cart-item');
                
                try {
                    const url = removeCartItemUrl + itemId;
                    const response = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    const result = await response.json();
                    
                    if (response.ok && result.status === 'success') {
                        // Remove item from DOM with animation
                        cartItem.style.transition = 'opacity 0.3s, transform 0.3s';
                        cartItem.style.opacity = '0';
                        cartItem.style.transform = 'translateX(-20px)';
                        
                        setTimeout(() => {
                            cartItem.remove();
                            // Reload to update summary
                            location.reload();
                        }, 300);
                    } else {
                        alert(result.message || 'Gagal menghapus item');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus item');
                }
            });
        });

        // Update price when quantity changes (local calculation)
        function updatePrice(cartItem) {
            const priceElement = cartItem.querySelector('.item-total');
            if (priceElement) {
                priceElement.classList.add('price-updated');
                setTimeout(() => {
                    priceElement.classList.remove('price-updated');
                }, 600);
            }
            // Update summary after quantity change
            updateSummary();
        }

        // Format number helper
        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        // Select all checkbox functionality
        const selectAllCheckbox = document.querySelector('.bg-white.rounded-xl.shadow-sm.p-4 .cart-checkbox');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');

        // Function to update summary based on checked items
        function updateSummary() {
            const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
            const checkedItemIds = checkedItems.map(cb => parseInt(cb.dataset.itemId));
            
            let subtotal = 0;
            let totalQty = 0;
            
            checkedItems.forEach(checkbox => {
                const itemId = parseInt(checkbox.dataset.itemId);
                const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
                if (cartItem) {
                    const itemTotalEl = cartItem.querySelector('.item-total');
                    const qtyInput = cartItem.querySelector('.qty-input');
                    if (itemTotalEl && qtyInput) {
                        const itemSubtotal = parseFloat(itemTotalEl.textContent.replace(/[^\d]/g, '')) || 0;
                        const quantity = parseInt(qtyInput.value) || 0;
                        subtotal += itemSubtotal;
                        totalQty += quantity;
                    }
                }
            });
            
            // Get discount from input
            const discountInput = document.getElementById('discount-input');
            const discount = parseFloat(discountInput?.value) || 0;
            const discountAmount = discount > 0 ? (subtotal * discount / 100) : 0;
            const total = subtotal - discountAmount;
            
            // Update summary elements
            const subtotalEl = document.getElementById('cart-subtotal');
            const subtotalLabel = document.getElementById('subtotal-label');
            const totalEl = document.getElementById('cart-total');
            const discountRow = document.getElementById('discount-row');
            const discountLabel = document.getElementById('discount-label');
            const discountAmountEl = document.getElementById('cart-discount');
            const mobileTotalEl = document.getElementById('mobile-cart-total');
            
            if (subtotalEl) {
                subtotalEl.textContent = 'Rp ' + formatNumber(subtotal);
            }
            
            if (subtotalLabel) {
                const productCount = checkedItems.length;
                subtotalLabel.textContent = `Subtotal (${productCount} produk)`;
            }
            
            if (totalEl) {
                totalEl.textContent = 'Rp ' + formatNumber(total);
                const productCount = checkedItems.length;
                const summaryInfo = totalEl.parentElement.querySelector('.text-xs');
                if (summaryInfo) {
                    summaryInfo.textContent = `${totalQty} pcs • ${productCount} produk`;
                }
            }
            
            if (discount > 0) {
                if (discountRow) discountRow.classList.remove('hidden');
                if (discountLabel) discountLabel.textContent = `Diskon (${formatNumber(discount)}%)`;
                if (discountAmountEl) discountAmountEl.textContent = '-Rp ' + formatNumber(discountAmount);
            } else {
                if (discountRow) discountRow.classList.add('hidden');
            }
            
            if (mobileTotalEl) {
                mobileTotalEl.textContent = 'Rp ' + formatNumber(total);
            }
            
            // Update select all checkbox text
            const selectAllText = selectAllCheckbox?.parentElement.querySelector('span');
            if (selectAllText) {
                const totalItems = itemCheckboxes.length;
                selectAllText.textContent = `Pilih Semua (${totalItems} produk)`;
            }
        }

        selectAllCheckbox?.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSummary();
        });

        // Individual checkbox change
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                }
                updateSummary();
            });
        });
        
        // Initial summary update after DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', updateSummary);
        } else {
            updateSummary();
        }

        // Apply Discount
        const applyDiscountBtn = document.getElementById('apply-discount-btn');
        const discountInput = document.getElementById('discount-input');
        const removeDiscountBtn = document.getElementById('remove-discount-btn');
        const applyDiscountUrl = '{{ route("dropshipper.cart.apply-discount") }}';

        if (applyDiscountBtn) {
            applyDiscountBtn.addEventListener('click', async function() {
                const discount = parseFloat(discountInput.value) || 0;
                
                if (discount < 0 || discount > 100) {
                    alert('Diskon harus antara 0% dan 100%');
                    return;
                }

                await applyDiscount(discount);
            });
        }

        // Quick discount buttons
        document.querySelectorAll('.discount-quick-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const discount = parseFloat(this.dataset.discount);
                discountInput.value = discount;
                await applyDiscount(discount);
            });
        });

        // Remove discount button
        if (removeDiscountBtn) {
            removeDiscountBtn.addEventListener('click', async function() {
                discountInput.value = 0;
                await applyDiscount(0);
            });
        }

        // Apply discount via API
        async function applyDiscount(discount) {
            try {
                const btn = applyDiscountBtn;
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Menerapkan...';
                btn.classList.add('opacity-50', 'cursor-not-allowed');

                const response = await fetch(applyDiscountUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ discount: discount })
                });

                const result = await response.json();

                if (response.ok && result.status === 'success') {
                    // Update UI
                    updateCartSummary(result.data);
                    
                    // Show success message
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-down';
                    messageDiv.textContent = result.message || 'Diskon berhasil diterapkan';
                    document.body.appendChild(messageDiv);
                    
                    setTimeout(() => {
                        messageDiv.remove();
                    }, 3000);

                    // Update summary after discount is applied
                    updateSummary();
                    
                    // Reload page after short delay to sync all data
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    alert(result.message || 'Gagal menerapkan diskon');
                    btn.disabled = false;
                    btn.textContent = originalText;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menerapkan diskon');
                applyDiscountBtn.disabled = false;
                applyDiscountBtn.textContent = 'Terapkan';
                applyDiscountBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        // Update cart summary in UI
        function updateCartSummary(data) {
            const subtotalEl = document.getElementById('cart-subtotal');
            const discountRow = document.getElementById('discount-row');
            const discountLabel = document.getElementById('discount-label');
            const discountAmountEl = document.getElementById('cart-discount');
            const totalEl = document.getElementById('cart-total');

            if (subtotalEl) {
                subtotalEl.textContent = 'Rp ' + formatNumber(data.subtotal || 0);
            }

            if (data.discount > 0) {
                if (discountRow) {
                    discountRow.classList.remove('hidden');
                }
                if (discountLabel) {
                    discountLabel.textContent = `Diskon (${formatNumber(data.discount)}%)`;
                }
                if (discountAmountEl) {
                    discountAmountEl.textContent = '-Rp ' + formatNumber(data.discount_amount || 0);
                }
            } else {
                if (discountRow) {
                    discountRow.classList.add('hidden');
                }
            }

            if (totalEl) {
                totalEl.textContent = 'Rp ' + formatNumber(data.total || 0);
            }

            // Update mobile cart total if exists
            const mobileTotalEl = document.getElementById('mobile-cart-total');
            if (mobileTotalEl) {
                mobileTotalEl.textContent = 'Rp ' + formatNumber(data.total || 0);
            }
        }

        // Checkout Form Handler - Direct to Midtrans
        const checkoutForm = document.getElementById('checkout-form');
        const checkoutBtn = document.getElementById('checkout-btn');
        const checkoutBtnText = document.getElementById('checkout-btn-text');
        const mobileCheckoutForm = document.getElementById('mobile-checkout-form');
        const mobileCheckoutBtn = document.getElementById('mobile-checkout-btn');
        const mobileCheckoutBtnText = document.getElementById('mobile-checkout-btn-text');

        function handleCheckout(form, btn, btnText) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Get checked item IDs
                const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
                const checkedItemIds = checkedItems.map(cb => parseInt(cb.dataset.itemId));
                
                if (checkedItemIds.length === 0) {
                    alert('Pilih minimal satu produk untuk checkout');
                    return;
                }
                
                // Get discount
                const discountInput = document.getElementById('discount-input');
                const discount = parseFloat(discountInput?.value) || 0;
                
                const originalText = btnText.textContent;
                btn.disabled = true;
                btnText.textContent = 'Memproses...';
                btn.classList.add('opacity-50', 'cursor-not-allowed');

                try {
                    const response = await fetch('{{ route("dropshipper.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            item_ids: checkedItemIds,
                            discount: discount
                        })
                    });

                    const result = await response.json();

                    if (response.ok && result.status === 'success' && result.snap_token) {
                        // Check if Midtrans Snap is loaded
                        if (typeof window.snap === 'undefined') {
                            alert('Midtrans Snap belum dimuat. Silakan refresh halaman dan coba lagi.');
                            btn.disabled = false;
                            btnText.textContent = originalText;
                            btn.classList.remove('opacity-50', 'cursor-not-allowed');
                            return;
                        }

                        // Directly open Midtrans Snap popup
                        window.snap.pay(result.snap_token, {
                            onSuccess: function(result){
                                alert("Pembayaran berhasil! Order: " + result.order_id);
                                window.location.href = '{{ route("dropshipper.orders") }}';
                            },
                            onPending: function(result){
                                alert("Menunggu pembayaran! Order: " + result.order_id);
                                window.location.href = '{{ route("dropshipper.payments") }}';
                            },
                            onError: function(result){
                                alert("Pembayaran gagal! Silakan coba lagi.");
                                btn.disabled = false;
                                btnText.textContent = originalText;
                                btn.classList.remove('opacity-50', 'cursor-not-allowed');
                            },
                            onClose: function(){
                                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                                btn.disabled = false;
                                btnText.textContent = originalText;
                                btn.classList.remove('opacity-50', 'cursor-not-allowed');
                            }
                        });
                    } else {
                        alert(result.message || 'Gagal melakukan checkout. Silakan coba lagi.');
                        btn.disabled = false;
                        btnText.textContent = originalText;
                        btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                } catch (error) {
                    console.error('Checkout error:', error);
                    alert('Terjadi kesalahan saat checkout. Silakan coba lagi.');
                    btn.disabled = false;
                    btnText.textContent = originalText;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });
        }

        // Attach handlers
        if (checkoutForm && checkoutBtn && checkoutBtnText) {
            handleCheckout(checkoutForm, checkoutBtn, checkoutBtnText);
        }

        if (mobileCheckoutForm && mobileCheckoutBtn && mobileCheckoutBtnText) {
            handleCheckout(mobileCheckoutForm, mobileCheckoutBtn, mobileCheckoutBtnText);
        }
    </script>
</body>
</html>