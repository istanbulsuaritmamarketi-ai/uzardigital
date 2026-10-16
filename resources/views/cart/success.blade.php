<x-frontend-layout>
    <x-slot name="title">Sipariş Başarılı - İstanbul Su Arıtma Marketi</x-slot>

    <div class="bg-gray-100 py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-green-500 py-8 text-center text-white">
                    <i class="fas fa-check-circle text-6xl mb-4"></i>
                    <h1 class="text-3xl font-bold">Siparişiniz Başarıyla Alındı!</h1>
                    <p class="mt-2 text-green-100">Bizi tercih ettiğiniz için teşekkür ederiz.</p>
                </div>
                
                <div class="p-8 text-center">
                    <div class="mb-8">
                        <p class="text-gray-600 mb-2">Sipariş Numarası</p>
                        <p class="text-4xl font-extrabold text-blue-600 tracking-widest">{{ $order->order_number }}</p>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-6 mb-8 text-left">
                        <h3 class="font-bold text-blue-900 mb-3"><i class="fas fa-info-circle mr-2"></i>Sırada Ne Var?</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>Siparişiniz ekibimiz tarafından incelenerek onaylanacaktır.</li>
                            <li>Servis ve montaj talebiniz varsa, bölge ekiplerimiz sizinle iletişime geçerek randevu planlayacaktır.</li>
                            <li>Siparişinizin durumunu "Sipariş Takibi" sayfasından Sipariş Numaranız ve Telefon Numaranız ile her zaman sorgulayabilirsiniz.</li>
                        </ul>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('order.track') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow transition-colors flex items-center justify-center">
                            <i class="fas fa-search mr-2"></i> Siparişimi Takip Et
                        </a>
                        <a href="{{ route('home') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 px-8 rounded-lg shadow-sm transition-colors">
                            Alışverişe Devam Et
                        </a>
                    </div>
                </div>
                
                @if($order->wants_service)
                <div class="bg-gray-50 p-6 border-t border-gray-100 text-sm text-center text-gray-500">
                    Siparişinizde ücretsiz kurulum/servis talebi bulunmaktadır. Müşteri temsilcilerimiz çok yakında sizi arayacaktır.
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 📊 Google Analytics 4 (GA4) & Google Ads E-Ticaret Satın Alma Takip Kodu -->
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            'event': 'purchase',
            'ecommerce': {
                'transaction_id': '{{ $order->order_number }}',
                'value': {{ $order->total_amount }},
                'currency': 'TRY',
                'items': [
                    @foreach($order->items as $item)
                    {
                        'item_id': '{{ $item->product_id }}',
                        'item_name': '{{ addslashes($item->product?->name ?? "Su Arıtma Ürünü") }}',
                        'price': {{ $item->unit_price }},
                        'quantity': {{ $item->quantity }}
                    }@if(!$loop->last),@endif
                    @endforeach
                ]
            }
        });

        // Google Ads Satın Alma Dönüşümü (AW-307666873 / on9fCLa47sEbELm_2pIB)
        if (typeof gtag === 'function') {
            gtag('event', 'conversion', {
                'send_to': 'AW-307666873/on9fCLa47sEbELm_2pIB',
                'value': {{ $order->total_amount }},
                'currency': 'TRY',
                'transaction_id': '{{ $order->order_number }}'
            });
        }
    </script>
</x-frontend-layout>
