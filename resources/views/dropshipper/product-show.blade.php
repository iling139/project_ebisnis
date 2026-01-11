@extends('layouts.dropshipper')

@section('title', 'Detail Produk')
@section('header', 'Detail Produk')

@section('content')
<div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div>
        <div class="aspect-square bg-gray-100 rounded-2xl flex items-center justify-center overflow-hidden">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover">
            @else
                <div class="text-gray-400">Gambar Produk</div>
            @endif
        </div>
        <div class="mt-4 grid grid-cols-4 gap-3">
            @if ($product->image)
                @for ($i = 0; $i < 4; $i++)
                    <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    </div>
                @endfor
            @else
                @for ($i = 0; $i < 4; $i++)
                    <div class="aspect-square bg-gray-100 rounded-lg"></div>
                @endfor
            @endif
        </div>
    </div>
    <div>
        <h2 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h2>
        <div class="text-sm text-gray-500 mt-1">{{ $product->category->name ?? 'Kategori' }}</div>
        <div class="mt-4">
            <div class="text-sm text-gray-600">Harga grosir</div>
            <div class="text-3xl font-semibold text-orange-600">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-500 mt-1">Min. {{ $product->min_order ?? 1 }} pcs</div>
        </div>
        <div class="mt-6">
            <label class="text-sm text-gray-700">Harga jual Anda</label>
            <input type="number" class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Masukkan harga jual">
            <div class="text-xs text-gray-500 mt-1">Estimasi margin: Rp 15.000 / pcs</div>
        </div>
        <div class="mt-6 flex gap-3">
            <button id="addToCartDetail" data-product-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" class="px-5 py-3 rounded-xl bg-orange-500 text-white hover:bg-orange-600">Tambah ke Keranjang</button>
            <a href="{{ route('dropshipper.catalog') }}" class="px-5 py-3 rounded-xl border border-gray-300 hover:bg-gray-50">Kembali ke Produk</a>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const btn = document.getElementById('addToCartDetail');
        if(btn){
            btn.addEventListener('click', async function(){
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
                        this.textContent = '✓ Ditambahkan ke Keranjang!';
                        this.classList.add('bg-green-500');
                        
                        // Reset after 2 seconds
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.classList.remove('bg-green-500');
                            this.disabled = false;
                        }, 2000);
                        
                        // Show toast notification if exists
                        const toast = document.getElementById('gh-toast');
                        if (toast) {
                            toast.classList.remove('-translate-y-4', 'opacity-0');
                            setTimeout(() => toast.classList.add('-translate-y-4', 'opacity-0'), 2000);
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
        }
    });
</script>
@endpush
@endsection

