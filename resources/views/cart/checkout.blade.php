<x-frontend-layout>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Siparişi Tamamla</h1>

            <div class="lg:grid lg:grid-cols-12 lg:gap-x-12">
                <!-- Sol Taraf: Sipariş Formu -->
                <div class="lg:col-span-7">
                    <!-- ⚡ GÜVENLİK & SIFIR RİSK BİLGİLENDİRMESİ -->
                    <div class="mb-6 p-4 sm:p-5 bg-gradient-to-r from-emerald-50 via-teal-50 to-blue-50 border-2 border-emerald-300 rounded-2xl sm:rounded-3xl shadow-xs flex items-center gap-3.5">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-500/20">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-black text-emerald-950 flex items-center gap-2">
                                <span>⚡ Kayıt Olmadan &amp; Kart Bilgisi Girmeden Sipariş</span>
                                <span class="bg-emerald-600 text-white text-[9px] px-2 py-0.5 rounded-full font-black uppercase">SIFIR RİSK</span>
                            </h3>
                            <p class="text-[11px] sm:text-xs text-emerald-800/90 mt-0.5 font-medium leading-relaxed">
                                Üye olmanıza ve kart bilgisi girmenize gerek yok! Sadece adresinizi yazın, yetkili servisimiz kapınıza gelsin; ödemeyi kapıda nakit veya POS ile güvenle yapın.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 mb-8">
                            <div class="bg-blue-600 px-6 py-4 border-b border-gray-200">
                                <h2 class="text-lg font-medium text-white">Teslimat Bilgileri</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="customer_name" class="block text-sm font-medium text-gray-700">Ad Soyad</label>
                                        <div class="mt-1">
                                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                        </div>
                                        @error('customer_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="customer_phone" class="block text-sm font-medium text-gray-700">Telefon Numarası</label>
                                        <div class="mt-1">
                                            <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="0555 555 55 55" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                        </div>
                                        @error('customer_phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="region_id" class="block text-sm font-medium text-gray-700">İlçe (Teslimat Bölgesi)</label>
                                        <div class="mt-1">
                                            <select id="region_id" name="region_id" required class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                                <option value="">-- Hizmet Verdiğimiz İlçeler --</option>
                                                @foreach($regions as $region)
                                                    <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>İstanbul - {{ $region->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">Sadece listede bulunan ilçelere servis ve teslimatımız vardır.</p>
                                        @error('region_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="address" class="block text-sm font-medium text-gray-700">Açık Adres</label>
                                        <div class="mt-1">
                                            <textarea id="address" name="address" rows="3" required class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('address') }}</textarea>
                                        </div>
                                        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="notes" class="block text-sm font-medium text-gray-700">Sipariş Notu (İsteğe Bağlı)</label>
                                        <div class="mt-1">
                                            <textarea id="notes" name="notes" rows="2" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 🎁 ÜCRETSİZ HEDİYE SEÇİM MODÜLÜ -->
                        <div class="mb-8">
                            <x-gift-selector :cart="$cart" />
                        </div>

                        <!-- Servis Desteği -->
                        <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 mb-8">
                            <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                                <h2 class="text-lg font-medium text-blue-900">Kurulum ve Servis Desteği</h2>
                            </div>
                            <div class="p-6">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="wants_service" name="wants_service" type="checkbox" value="1" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="wants_service" class="font-medium text-gray-700">Bu siparişim için kurulum/montaj desteği istiyorum.</label>
                                        <p class="text-gray-500">Müşteri temsilcilerimiz servis detayları için sizinle iletişime geçecektir.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ödeme Yöntemi -->
                        <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-200 mb-8">
                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                                <h2 class="text-base font-black text-gray-900 flex items-center gap-2">
                                    <i class="fas fa-wallet text-blue-600"></i> Ödeme Yöntemi Seçin
                                </h2>
                                <span class="text-xs text-gray-400 font-bold">256-bit SSL Güvenli</span>
                            </div>
                            <div class="p-6 space-y-4">
                                @if(($siteSettings['paytr_active'] ?? '0') == '1')
                                    <!-- PayTR Kredi Kartı Seçeneği -->
                                    <label class="flex items-start p-4 rounded-2xl border-2 border-emerald-500 bg-emerald-50/40 cursor-pointer transition-all hover:bg-emerald-50/70">
                                        <input id="payment_paytr" name="payment_method" type="radio" value="paytr" checked class="mt-1 focus:ring-emerald-500 h-4 w-4 text-emerald-600 border-gray-300">
                                        <div class="ml-3 flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="block text-sm font-black text-gray-900 flex items-center gap-2">
                                                    <span>💳 Kredi / Banka Kartı (PayTR Güvenli Ödeme)</span>
                                                    <span class="bg-emerald-600 text-white text-[10px] font-black px-2 py-0.5 rounded-full">Taksit İmkanı</span>
                                                </span>
                                            </div>
                                            <span class="block text-xs text-gray-600 mt-1">
                                                Siparişi onayla dediğinizde doğrudan PayTR'ın 256-bit SSL korumalı resmi sayfasına yönlendirilirsiniz. Tüm banka kartlarına taksit avantajı!
                                            </span>
                                        </div>
                                    </label>

                                    <!-- Kapıda Ödeme Seçeneği -->
                                    <label class="flex items-start p-4 rounded-2xl border border-gray-200 hover:border-gray-300 cursor-pointer transition-all">
                                        <input id="payment_cod" name="payment_method" type="radio" value="cod" class="mt-1 focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                        <div class="ml-3 flex-1">
                                            <span class="block text-sm font-bold text-gray-900">💵 Kapıda Ödeme (Nakit veya Kredi Kartı)</span>
                                            <span class="block text-xs text-gray-500 mt-1">Ürünü teslim alırken veya teknisyenimiz montajı yaptıktan sonra kapıda ödeyin.</span>
                                        </div>
                                    </label>
                                @else
                                    <!-- Sadece Kapıda Ödeme -->
                                    <div class="flex items-center p-3 bg-gray-50 rounded-2xl">
                                        <input id="payment_cod" name="payment_method" type="radio" value="cod" checked class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                        <label for="payment_cod" class="ml-3 flex flex-col cursor-pointer">
                                            <span class="block text-sm font-bold text-gray-900">💵 Kapıda Ödeme (Nakit veya Kredi Kartı)</span>
                                            <span class="block text-xs text-gray-500 mt-0.5">Ürünü teslim alırken veya kurulum yapıldıktan sonra ödeyin.</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Sağ Taraf: Sipariş Özeti -->
                <div class="lg:col-span-5 mt-8 lg:mt-0">
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 sticky top-24">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-medium text-gray-900">Sipariş Özeti</h2>
                        </div>
                        <div class="p-6">
                            <ul class="divide-y divide-gray-200 mb-6">
                                @foreach($cart as $item)
                                    <li class="py-4 flex">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-gray-900">{{ $item['name'] }}</h4>
                                            <p class="text-sm text-gray-500">Adet: {{ $item['quantity'] }}</p>
                                        </div>
                                        <p class="text-sm font-medium text-gray-900">{{ number_format($item['price'] * $item['quantity'], 2) }} TL</p>
                                    </li>
                                @endforeach
                            </ul>
                            
                            <dl class="border-t border-gray-200 pt-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm text-gray-600">Ara Toplam</dt>
                                    <dd class="text-sm font-medium text-gray-900">{{ number_format($subtotal, 2, ',', '.') }} TL</dd>
                                </div>

                                @if(isset($discount) && $discount > 0)
                                    <div class="flex items-center justify-between text-emerald-600 font-bold">
                                        <dt class="text-sm flex items-center gap-1">
                                            <i class="fas fa-ticket-alt text-xs"></i> Kupon İndirimi ({{ $couponData['code'] ?? '' }})
                                        </dt>
                                        <dd class="text-sm">-{{ number_format($discount, 2, ',', '.') }} TL</dd>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between">
                                    <dt class="text-sm text-gray-600">Teslimat & Kurulum</dt>
                                    <dd class="text-sm font-medium text-green-600">Ücretsiz</dd>
                                </div>
                                <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                                    <dt class="text-base font-bold text-gray-900">Ödenecek Tutar</dt>
                                    <dd class="text-xl font-black text-blue-600">{{ number_format($total, 2, ',', '.') }} TL</dd>
                                </div>
                            </dl>

                            <div class="mt-8">
                                <button type="submit" form="checkout-form" class="w-full bg-green-600 border border-transparent rounded-md shadow-sm py-4 px-4 text-base font-bold text-white hover:bg-green-700 focus:outline-none transition-colors">
                                    Siparişi Tamamla
                                </button>
                                <p class="mt-4 text-xs text-center text-gray-500">
                                    Siparişi tamamla butonuna basarak Mesafeli Satış Sözleşmesi'ni kabul etmiş sayılırsınız.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
