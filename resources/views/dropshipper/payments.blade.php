@extends('layouts.dropshipper')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-2">Daftar Pembayaran</h2>
        <p class="text-gray-600">Selesaikan pembayaran untuk pesanan Anda</p>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $order->order_code }}</h3>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            
                            @if($order->items->count() > 0)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-2">Item:</p>
                                    <div class="space-y-1">
                                        @foreach($order->items->take(3) as $item)
                                            <div class="text-sm text-gray-700">
                                                • {{ $item->product->name ?? 'N/A' }} 
                                                <span class="text-gray-500">({{ $item->quantity }} pcs × Rp {{ number_format($item->price) }})</span>
                                            </div>
                                        @endforeach
                                        @if($order->items->count() > 3)
                                            <p class="text-sm text-gray-500">+ {{ $order->items->count() - 3 }} item lainnya</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            <div class="flex items-center gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Total:</span>
                                    <span class="font-bold text-lg text-orange-600 ml-2">Rp {{ number_format($order->total) }}</span>
                                </div>
                                @if($order->payment)
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment->status)) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex-shrink-0">
                            <button
                                class="pay-btn px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition shadow-sm hover:shadow-md"
                                data-id="{{ $order->id }}"
                                data-order-code="{{ $order->order_code }}">
                                Bayar Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Pembayaran Tertunda</h3>
            <p class="text-gray-600 mb-4">Semua pembayaran Anda telah diselesaikan.</p>
            <a href="{{ route('dropshipper.catalog') }}" class="inline-block px-6 py-2 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600 transition">
                Lanjut Belanja
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.pay-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const orderId = this.dataset.id;
            const orderCode = this.dataset.orderCode;
            const originalText = this.textContent;
            
            // Disable button and show loading
            this.disabled = true;
            this.textContent = 'Memproses...';
            this.classList.add('opacity-50', 'cursor-not-allowed');
            
            try {
                const res = await fetch(`/dropshipper/payments/${orderId}/pay`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
                
                if (!res.ok) {
                    const error = await res.json();
                    alert(error.message || 'Gagal memproses pembayaran');
                    this.disabled = false;
                    this.textContent = originalText;
                    this.classList.remove('opacity-50', 'cursor-not-allowed');
                    return;
                }

                let snapToken;
                const contentType = res.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    const data = await res.json();
                    snapToken = data.snap_token || data;
                } else {
                    snapToken = await res.text();
                }
                
                if (!snapToken) {
                    alert('Gagal mendapatkan token pembayaran');
                    this.disabled = false;
                    this.textContent = originalText;
                    this.classList.remove('opacity-50', 'cursor-not-allowed');
                    return;
                }
                
                // Open Midtrans Snap popup
                window.snap.pay(snapToken, {
                    onSuccess: function(result){
                        alert("Pembayaran berhasil! Order: " + result.order_id);
                        window.location.href = '{{ route("dropshipper.orders") }}';
                    },
                    onPending: function(result){
                        alert("Menunggu pembayaran! Order: " + result.order_id);
                        window.location.reload();
                    },
                    onError: function(result){
                        alert("Pembayaran gagal! Silakan coba lagi.");
                        this.disabled = false;
                        this.textContent = originalText;
                        this.classList.remove('opacity-50', 'cursor-not-allowed');
                    }.bind(this),
                    onClose: function(){
                        alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                        this.disabled = false;
                        this.textContent = originalText;
                        this.classList.remove('opacity-50', 'cursor-not-allowed');
                    }.bind(this)
                });

            } catch (err) {
                console.error('Payment error:', err);
                alert('Terjadi kesalahan sistem. Silakan coba lagi.');
                this.disabled = false;
                this.textContent = originalText;
                this.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    });
});
</script>
@endpush
@endsection
