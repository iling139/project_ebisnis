<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - GrosirHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        'display': ['Outfit', 'sans-serif'],
                        'body': ['DM Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }

        /* Custom Animations */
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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

        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        .animate-scale-in {
            animation: scaleIn 0.3s ease-out;
        }

        /* Product Card Hover Effects */
        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            transform: translateY(-4px);
        }

        .product-image {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        /* Filter Checkbox Style */
        .filter-checkbox:checked {
            background-color: #f97316;
            border-color: #f97316;
        }

        /* Price Range Slider */
        input[type="range"] {
            -webkit-appearance: none;
            appearance: none;
            background: transparent;
            cursor: pointer;
        }

        input[type="range"]::-webkit-slider-track {
            background-color: #fed7aa;
            height: 6px;
            border-radius: 3px;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            background-color: #f97316;
            height: 20px;
            width: 20px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(249, 115, 22, 0.4);
            margin-top: -7px;
        }

        input[type="range"]::-moz-range-track {
            background-color: #fed7aa;
            height: 6px;
            border-radius: 3px;
        }

        input[type="range"]::-moz-range-thumb {
            background-color: #f97316;
            height: 20px;
            width: 20px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(249, 115, 22, 0.4);
        }

        /* Scrollbar Styling */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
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

        /* Badge pulse animation */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .badge-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Grid stagger animation */
        .product-card:nth-child(1) { animation-delay: 0s; }
        .product-card:nth-child(2) { animation-delay: 0.05s; }
        .product-card:nth-child(3) { animation-delay: 0.1s; }
        .product-card:nth-child(4) { animation-delay: 0.15s; }
        .product-card:nth-child(5) { animation-delay: 0.2s; }
        .product-card:nth-child(6) { animation-delay: 0.25s; }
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
                    <!-- Search Bar -->
                    <div class="hidden md:block w-64">
                        <form method="GET" action="{{ route('dropshipper.catalog') }}" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Cari produk...">
                            @if(request('categories'))
                                @foreach(request('categories') as $catId)
                                    <input type="hidden" name="categories[]" value="{{ $catId }}">
                                @endforeach
                            @endif
                            @if(request('min_price'))
                                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                            @endif
                            @if(request('max_price'))
                                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                            @endif
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif
                        </form>
                    </div>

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
                                JD
                            </button>
                            <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 animate-slide-down">
                                <a href="{{ route('dropshipper.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profil Saya</a>
                                <a href="{{ route('dropshipper.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Pengaturan Akun</a>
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

        <!-- Mobile Search Bar -->
        <div class="md:hidden px-4 pb-4">
            <form method="GET" action="{{ route('dropshipper.catalog') }}" class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Cari produk...">
                @if(request('categories'))
                    @foreach(request('categories') as $catId)
                        <input type="hidden" name="categories[]" value="{{ $catId }}">
                    @endforeach
                @endif
                @if(request('min_price'))
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                @endif
                @if(request('max_price'))
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 mb-20 md:mb-0">
        <!-- Breadcrumb -->
        <div class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
            <a href="index.html" class="hover:text-primary">Beranda</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>
            <span class="text-primary font-medium">Katalog Produk</span>
        </div>

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3 font-display">Katalog Produk</h1>
            <p class="text-gray-600 text-lg">Temukan produk grosir terbaik dengan harga kompetitif</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-64 flex-shrink-0">
                <form method="GET" action="{{ route('dropshipper.catalog') }}">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg text-gray-900 font-display">Filter</h3>
                        <a href="{{ route('dropshipper.catalog') }}"
                        class="text-primary text-sm font-medium hover:text-primary-dark">
                            Reset
                        </a>
                    </div>

                    <!-- Category Filter -->
                    @foreach ($categories as $category)
                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                        <input
                            type="checkbox"
                            name="categories[]"
                            value="{{ $category->id }}"
                            class="filter-checkbox w-4 h-4 mr-3"
                            {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}
                        >
                        <span class="text-gray-700 text-sm">{{ $category->name }}</span>
                    </label>
                    
                    @endforeach
                    <button
                        type="submit"
                        class="w-full bg-primary text-white py-2 rounded-lg font-semibold"
                    >
                        Terapkan Filter
                    </button>


                    <hr class="my-6 border-gray-200">

                    <!-- Price Range Filter -->
                     <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 mb-3">Rentang Harga</h4>

                        <div class="flex items-center space-x-2">
                            <input type="number"
                                name="min_price"
                                value="{{ request('min_price') }}"
                                placeholder="Min"
                                class="w-full px-3 py-2 border rounded-lg">

                            <span>-</span>

                            <input type="number"
                                name="max_price"
                                value="{{ request('max_price') }}"
                                placeholder="Max"
                                class="w-full px-3 py-2 border rounded-lg">
                        </div>

                        <button type="submit"
                                class="mt-3 w-full bg-primary text-white py-2 rounded-lg">
                            Terapkan
                        </button>
                    </div>

                    <!-- <hr class="my-6 border-gray-200"> -->

                    <!-- Minimum Order Filter -->
                    <!-- <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 mb-3 font-display">Minimum Order</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <span class="text-gray-700 text-sm">1-10 pcs</span>
                            </label>
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <span class="text-gray-700 text-sm">11-50 pcs</span>
                            </label>
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <span class="text-gray-700 text-sm">51-100 pcs</span>
                            </label>
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <span class="text-gray-700 text-sm">100+ pcs</span>
                            </label>
                        </div>
                    </div> -->

                    <!-- <hr class="my-6 border-gray-200"> -->

                    <!-- Rating Filter -->
                    <!-- <div>
                        <h4 class="font-semibold text-gray-900 mb-3 font-display">Rating Supplier</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                    <span class="ml-2 text-gray-700 text-sm">4.5+ Bintang</span>
                                </div>
                            </label>
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                    <span class="ml-2 text-gray-700 text-sm">4.0+ Bintang</span>
                                </div>
                            </label>
                            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                                <input type="checkbox" class="filter-checkbox w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mr-3">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                    <span class="ml-2 text-gray-700 text-sm">3.5+ Bintang</span>
                                </div>
                            </label>
                        </div>
                    </div> -->
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Sort & View Options -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-600 text-sm">Menampilkan</span>
                        <span class="font-bold text-gray-900">{{ $topProducts->count() }}</span>
                        <span class="text-gray-600 text-sm">produk</span>
                    </div>
                    
                    <div class="flex items-center space-x-4 w-full md:w-auto">
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600 text-sm">Urutkan:</span>
                            <select name="sort"
                                    onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium cursor-pointer">

                                <option value="terlaris" {{ request('sort')=='terlaris'?'selected':'' }}>
                                    Terpopuler
                                </option>
                                <option value="termurah" {{ request('sort')=='termurah'?'selected':'' }}>
                                    Harga Terendah
                                </option>
                                <option value="termahal" {{ request('sort')=='termahal'?'selected':'' }}>
                                    Harga Tertinggi
                                </option>
                                <option value="terbaru" {{ request('sort')=='terbaru'?'selected':'' }}>
                                    Terbaru
                                </option>
                            </select>
                        </div>
                    </div>      
                </div>

                <!-- Active Filters -->
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <span class="text-sm text-gray-600">Filter Aktif:</span>
                    @foreach ($categories as $category)
                        @if (in_array($category->id, request('categories', [])))
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-primary/10 text-primary border border-primary/20">
                                {{ $category->name }}
                            </span>
                        @endif
                    @endforeach
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                    @foreach ($topProducts as $product)
                    <div class="product-card bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl group">
                        <div class="relative overflow-hidden">
                            @if ($product->primaryImage && $product->primaryImage->path)
                                <img src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="product-image aspect-square w-full object-cover">
                            @else
                                <div class="product-image aspect-square bg-gradient-to-br from-orange-50 via-pink-50 to-purple-50"></div>
                            @endif

                            @if ($product->discount > 0)
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                                    -{{ $product->discount }}%
                                </span>
                            @endif
                        </div>

                        <div class="p-4">
                            <a href="{{ route('dropshipper.product.show', $product->id) }}" class="block">
                                <h4 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 hover:text-primary">
                                    {{ $product->name }}
                                </h4>
                            </a>

                            <div class="flex items-baseline gap-1 mb-3">
                                <span class="text-xl font-bold text-primary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-gray-500">/pcs</span>
                            </div>

                            <div class="text-xs text-gray-600 mb-3">
                                Min. {{ $product->min_order ?? 1 }} pcs
                            </div>

                            <button 
                                class="add-to-cart-btn w-full bg-primary text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-primary-dark transition"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}">
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                    @endforeach
                    
                </div>

                <!-- Pagination -->
                <div class="flex items-center justify-between py-6 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        Menampilkan
                        <span class="font-semibold">
                            {{ $topProducts->firstItem() }}–{{ $topProducts->lastItem() }}
                        </span>
                        dari
                        <span class="font-semibold">{{ $topProducts->total() }}</span>
                        produk
                    </div>
                    <div class="mt-6">
                        {{ $topProducts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Mobile Bottom Navigation -->
    <div class="md:hidden bg-white border-t border-gray-200 fixed bottom-0 left-0 right-0 z-50 shadow-lg">
        <div class="flex justify-around items-center h-16">
            <a href="{{ route('dropshipper.dashboard') }}" class="flex flex-col items-center justify-center {{ request()->routeIs('dropshipper.dashboard') ? 'text-primary' : 'text-gray-700 hover:text-primary' }} transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="text-xs mt-1">Beranda</span>
            </a>
            <a href="{{ route('dropshipper.catalog') }}" class="flex flex-col items-center justify-center {{ request()->routeIs('dropshipper.catalog') ? 'text-primary' : 'text-gray-700 hover:text-primary' }} transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                </svg>
                <span class="text-xs mt-1 {{ request()->routeIs('dropshipper.catalog') ? 'font-semibold' : '' }}">Produk</span>
            </a>
            <a href="{{ route('dropshipper.orders') }}" class="flex flex-col items-center justify-center {{ request()->routeIs('dropshipper.orders') ? 'text-primary' : 'text-gray-700 hover:text-primary' }} transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span class="text-xs mt-1">Pesanan</span>
            </a>
            <a href="{{ route('dropshipper.cart') }}" class="flex flex-col items-center justify-center text-gray-700 hover:text-primary transition relative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <span class="absolute -top-1 right-3 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">3</span>
                <span class="text-xs mt-1">Keranjang</span>
            </a>
        </div>
    </div>

    <script>
        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Add interactive hover effects
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const originalText = this.textContent;
                
                // Disable button
                this.disabled = true;
                this.textContent = 'Menambahkan...';
                
                try {
                    const response = await fetch('{{ route("dropshipper.cart.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: 1
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (response.ok) {
                        // Show success message
                        this.textContent = '✓ Ditambahkan!';
                        this.classList.add('bg-green-500');
                        
                        // Reset after 2 seconds
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.classList.remove('bg-green-500');
                            this.disabled = false;
                        }, 2000);
                        
                        // Update cart badge if exists
                        const cartBadge = document.querySelector('.cart-badge-count');
                        if (cartBadge && result.cart_items_count) {
                            cartBadge.textContent = result.cart_items_count;
                        }
                    } else {
                        alert(result.message || 'Gagal menambahkan ke keranjang');
                        this.textContent = originalText;
                        this.disabled = false;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menambahkan ke keranjang');
                    this.textContent = originalText;
                    this.disabled = false;
                }
            });
        });
    </script>
</body>
</html>
