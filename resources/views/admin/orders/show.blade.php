<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="font-black text-2xl text-slate-900 leading-tight">
                        🌸 Sipariş #{{ $order->order_number }}
                    </h2>
                    @php
                        $statusBadge = match($order->status) {
                            'Yeni Sipariş', 'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'Atölyede Hazırlanıyor', 'Hazırlanıyor', 'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'Fotoğraf Onayında' => 'bg-purple-100 text-purple-800 border-purple-200',
                            'Kuryede / Dağıtımda', 'Yolda', 'on_delivery', 'Kuryede' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'Teslim Edildi', 'Tamamlandı' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'İptal Edildi', 'İptal edildi', 'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-slate-100 text-slate-800 border-slate-200'
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-black border {{ $statusBadge }}">
                        {{ $order->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Sipariş Tarihi: {{ $order->created_at->translatedFormat('d F Y, H:i') }} ({{ $order->created_at->diffForHumans() }})
                </p>
            </div>

            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '90' . substr($cleanPhone, 1);
                } elseif (!str_starts_with($cleanPhone, '90')) {
                    $cleanPhone = '90' . $cleanPhone;
                }
                
                $itemsSummary = $order->items->map(fn($i) => ($i->product->name ?? 'Çiçek') . ' (' . $i->quantity . ' Adet)')->implode(', ');
                $deliveryDateStr = $order->delivery_date ? \Carbon\Carbon::parse($order->delivery_date)->translatedFormat('d F Y') : 'Bugün';

                $waMsg = "🌸 *YENİÇİÇEK — SİPARİŞ BİLGİLENDİRMESİ*\n\n"
                       . "Sayın *" . $order->customer_name . "*,\n\n"
                       . "Sipariş Numaranız: *#" . $order->order_number . "*\n"
                       . "Durum: *" . $order->status . "*\n\n"
                       . "*Çiçek & Ürünler:*\n" . $itemsSummary . "\n\n"
                       . "👤 *Alıcı:* " . ($order->recipient_name ?? $order->customer_name) . "\n"
                       . "📍 *Teslimat Bölgesi:* " . ($order->recipient_district ?? ($order->region->name ?? 'İstanbul')) . "\n"
                       . "⏰ *Teslimat Zamanı:* " . $deliveryDateStr . " / " . ($order->delivery_time_slot ?? 'Standart') . "\n"
                       . ($order->card_note ? "💌 *Kart Notunuz:* \"" . $order->card_note . "\"\n" : "")
                       . "\n💰 *Toplam Tutar:* " . number_format($order->total_amount, 2, ',', '.') . " TL\n\n"
                       . "🔍 *Canlı Sipariş & Fotoğraf Takibi:*\n" . url('/siparis-takip?order_number=' . $order->order_number . '&phone=' . $order->customer_phone) . "\n\n"
                       . "Yeniçiçek'i tercih ettiğiniz için teşekkür ederiz! 🌿";

                $whatsappUrl = "https://wa.me/" . $cleanPhone . "?text=" . urlencode($waMsg);
            @endphp

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ $whatsappUrl }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shadow-xs transition">
                    <i class="fab fa-whatsapp text-sm"></i> WhatsApp Bildirimi
                </a>
                <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-4 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-xs transition">
                    <i class="fas fa-print"></i> Sipariş Fişi (Yazdır)
                </a>
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('#{{ $order->order_number }} numaralı çiçek siparişini kalıcı olarak silmek istediğinize emin misiniz?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3.5 py-2.5 rounded-xl text-xs flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                        <i class="fas fa-trash-alt"></i> Sil
                    </button>
                </form>
                <a href="{{ route('admin.orders.index') }}" class="bg-white hover:bg-slate-100 text-slate-700 font-bold px-3.5 py-2.5 rounded-xl text-xs border border-slate-200 transition">
                    Siparişler
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1536px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-xs font-bold flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- ============================================== -->
                <!-- SOL SÜTUN (7 KOLON): ÇİÇEKÇİLİK ATÖLYE & OPERASYON -->
                <!-- ============================================== -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- 🌸 1. ATÖLYE HAZIRLIK FOTOĞRAFI (ÇİÇEKÇİLİK İMZA ÖZELLİĞİ) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-base">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <div>
                                    <h3 class="font-black text-sm text-slate-900">Atölye Hazırlık Fotoğrafı</h3>
                                    <p class="text-[11px] text-slate-400">Çiçek bağlandıktan sonra çekilerek müşterinin onayına sunulur</p>
                                </div>
                            </div>
                            @if($order->preparation_photo)
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1">
                                    <i class="fas fa-check"></i> Fotoğraf Yayında
                                </span>
                            @else
                                <span class="bg-amber-100 text-amber-800 text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1">
                                    <i class="fas fa-clock"></i> Fotoğraf Bekleniyor
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                            <!-- Fotoğraf Önizleme -->
                            <div>
                                @if($order->preparation_photo)
                                    <div class="relative rounded-2xl overflow-hidden border border-purple-200 shadow-md group">
                                        <img src="{{ asset('storage/' . $order->preparation_photo) }}" 
                                             alt="Hazırlık Fotoğrafı" 
                                             class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300">
                                        <a href="{{ asset('storage/' . $order->preparation_photo) }}" target="_blank"
                                           class="absolute bottom-2 right-2 bg-slate-950/80 hover:bg-slate-900 text-white text-[10px] font-bold px-2.5 py-1.5 rounded-lg backdrop-blur-xs flex items-center gap-1">
                                            <i class="fas fa-expand"></i> Tam Boyut Gör
                                        </a>
                                    </div>
                                @else
                                    <div class="w-full h-56 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 flex flex-col items-center justify-center p-4 text-center">
                                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xl mb-2">
                                            <i class="fas fa-image"></i>
                                        </div>
                                        <span class="text-xs font-bold text-slate-600">Henüz Fotoğraf Yüklenmedi</span>
                                        <span class="text-[10px] text-slate-400 mt-0.5">Çiçeği hazırlayınca cep telefonuyla fotoğraf çekip yükleyin</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Fotoğraf Yükleme Formu -->
                            <div>
                                <form action="{{ route('admin.orders.uploadPhoto', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                            {{ $order->preparation_photo ? 'Fotoğrafı Güncelle / Değiştir' : 'Yeni Fotoğraf Seç' }}
                                        </label>
                                        <input type="file" name="preparation_photo" accept="image/*" required
                                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-xl p-1 bg-white cursor-pointer">
                                        @error('preparation_photo')
                                            <p class="text-rose-600 text-[10px] mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Durumu Otomatik Güncelle:</label>
                                        <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-purple-500">
                                            <option value="Fotoğraf Onayında" selected>Fotoğraf Onayında (Müşteriye SMS/Mail Gider)</option>
                                            <option value="Kuryede / Dağıtımda">Kuryede / Dağıtımda (Doğrudan Yola Çıkar)</option>
                                            <option value="{{ $order->status }}">Mevcut Durumu Koru ({{ $order->status }})</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-black py-2.5 px-4 rounded-xl text-xs shadow-md shadow-purple-600/20 transition-all flex items-center justify-center gap-2">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>{{ $order->preparation_photo ? 'Yeni Fotoğrafı Kaydet' : 'Fotoğrafı Yükle ve Onaya Sun' }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- 🌸 2. SİPARİŞ DURUMU & TESLİMAT ZAMANI GÜNCELLEME -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
                        <div class="flex items-center gap-2.5 pb-4 mb-4 border-b border-slate-100">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                                <i class="fas fa-sliders-h"></i>
                            </div>
                            <div>
                                <h3 class="font-black text-sm text-slate-900">Sipariş Durumu &amp; Zamanlama</h3>
                                <p class="text-[11px] text-slate-400">Çiçek hazırlık aşamalarını ve teslimat slotunu yönetin</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Aşama / Durum:</label>
                                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                        <option value="Yeni Sipariş" {{ in_array($order->status, ['Yeni Sipariş', 'pending']) ? 'selected' : '' }}>🟡 Yeni Sipariş</option>
                                        <option value="Atölyede Hazırlanıyor" {{ in_array($order->status, ['Atölyede Hazırlanıyor', 'Hazırlanıyor', 'processing']) ? 'selected' : '' }}>🔵 Atölyede Hazırlanıyor</option>
                                        <option value="Fotoğraf Onayında" {{ $order->status === 'Fotoğraf Onayında' ? 'selected' : '' }}>🟣 Fotoğraf Onayında</option>
                                        <option value="Kuryede / Dağıtımda" {{ in_array($order->status, ['Kuryede / Dağıtımda', 'Yolda', 'on_delivery', 'Kuryede']) ? 'selected' : '' }}>🚚 Kuryede / Dağıtımda</option>
                                        <option value="Teslim Edildi" {{ in_array($order->status, ['Teslim Edildi', 'Tamamlandı']) ? 'selected' : '' }}>🟢 Teslim Edildi</option>
                                        <option value="İptal Edildi" {{ in_array($order->status, ['İptal Edildi', 'İptal edildi', 'cancelled']) ? 'selected' : '' }}>🔴 İptal Edildi</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Ödeme Durumu:</label>
                                    <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>✅ Ödendi (3D Secure / Onaylı)</option>
                                        <option value="pending" {{ $order->payment_status !== 'paid' ? 'selected' : '' }}>⏳ Ödeme Bekleniyor / Kapıda</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Teslimat Tarihi:</label>
                                    <input type="date" name="delivery_date" value="{{ $order->delivery_date ? \Carbon\Carbon::parse($order->delivery_date)->format('Y-m-d') : '' }}"
                                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Teslimat Saat Aralığı:</label>
                                    <select name="delivery_time_slot" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                        <option value="09:00 - 12:00 (Sabah)" {{ $order->delivery_time_slot == '09:00 - 12:00 (Sabah)' ? 'selected' : '' }}>09:00 - 12:00 (Sabah)</option>
                                        <option value="12:00 - 15:00 (Öğle)" {{ ($order->delivery_time_slot == '12:00 - 15:00 (Öğle)' || !$order->delivery_time_slot) ? 'selected' : '' }}>12:00 - 15:00 (Öğle)</option>
                                        <option value="15:00 - 18:00 (Öğleden Sonra)" {{ $order->delivery_time_slot == '15:00 - 18:00 (Öğleden Sonra)' ? 'selected' : '' }}>15:00 - 18:00 (Öğleden Sonra)</option>
                                        <option value="18:00 - 22:00 (Akşam)" {{ $order->delivery_time_slot == '18:00 - 22:00 (Akşam)' ? 'selected' : '' }}>18:00 - 22:00 (Akşam)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Dahili Operasyon Notu / Kurye Notu:</label>
                                <textarea name="notes" rows="2" placeholder="Örn: Kapıda güvenlik var, zile basılmasın telefon edilsin..."
                                          class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">{{ $order->notes }}</textarea>
                            </div>

                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-2.5 px-6 rounded-xl text-xs shadow-md shadow-blue-600/20 transition-all">
                                Durum ve Zamanlamayı Kaydet
                            </button>
                        </form>
                    </div>

                    <!-- 🌸 3. MÜHÜRLÜ ZARFLI KART NOTU KARTI -->
                    <div class="bg-gradient-to-br from-rose-50 to-pink-50/50 rounded-3xl p-6 border border-rose-200 shadow-xs relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-rose-200/30 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="flex items-center justify-between pb-3 mb-4 border-b border-rose-200/60">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center text-sm shadow-xs">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-sm text-rose-950">Mühürlü Çiçek Kart Notu</h4>
                                    <span class="text-[10px] text-rose-600 font-bold">Özel Zarf İçinde Bukete İliştirilir</span>
                                </div>
                            </div>
                            @if($order->is_anonymous)
                                <span class="bg-rose-200/80 text-rose-900 text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1 border border-rose-300">
                                    <i class="fas fa-user-secret"></i> Gizli Gönderim (İsimsiz)
                                </span>
                            @else
                                <span class="bg-white/80 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-rose-200">
                                    Gönderici: {{ $order->sender_name ?: $order->customer_name }}
                                </span>
                            @endif
                        </div>

                        <div class="bg-white/90 backdrop-blur-xs p-5 rounded-2xl border border-rose-100 shadow-2xs">
                            @if($order->card_note)
                                <p class="text-sm text-slate-800 font-serif italic leading-relaxed whitespace-pre-line">
                                    "{{ $order->card_note }}"
                                </p>
                                <div class="mt-4 pt-3 border-t border-rose-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-400 font-medium">İmza:</span>
                                    <span class="font-black text-rose-600 font-serif">
                                        {{ $order->is_anonymous ? 'Gizli Bir Hayran 🌹' : ($order->sender_name ?: $order->customer_name) }}
                                    </span>
                                </div>
                            @else
                                <div class="text-slate-400 text-xs italic py-2">
                                    Müşteri bu siparişe kart notu eklemedi.
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- ============================================== -->
                <!-- SAĞ SÜTUN (5 KOLON): ALICI, GÖNDERİCİ & FİNANSAL DETAYLAR -->
                <!-- ============================================== -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- 🌸 4. ALICI & TESLİMAT ADRESİ -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-sm">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h4 class="font-black text-sm text-slate-900">Alıcı ve Teslimat Bilgisi</h4>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">Alıcı Adı:</span>
                                <span class="font-black text-slate-900">{{ $order->recipient_name ?: $order->customer_name }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">Alıcı Telefonu:</span>
                                <a href="tel:{{ $order->recipient_phone ?: $order->customer_phone }}" class="font-black text-blue-600 hover:underline">
                                    {{ $order->recipient_phone ?: $order->customer_phone }}
                                </a>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">Teslimat İlçesi:</span>
                                <span class="font-black text-slate-900">{{ $order->recipient_district ?: ($order->region->name ?? 'İstanbul') }}</span>
                            </div>
                            <div class="py-1">
                                <span class="text-slate-400 font-medium block mb-1">Açık Adres:</span>
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-700 leading-relaxed font-medium">
                                    {{ $order->address }}
                                </div>
                                <div class="mt-2 text-right">
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->address . ' ' . ($order->recipient_district ?? '')) }}" 
                                       target="_blank" 
                                       class="text-[11px] font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
                                        <i class="fas fa-external-link-alt text-[9px]"></i> Google Haritalar'da Aç
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 🌸 5. GÖNDERİCİ (MÜŞTERİ) DETAYLARI -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm">
                                <i class="fas fa-user"></i>
                            </div>
                            <h4 class="font-black text-sm text-slate-900">Siparişi Veren (Müşteri)</h4>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">Müşteri Adı:</span>
                                <span class="font-black text-slate-900">{{ $order->customer_name }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">Telefon:</span>
                                <a href="tel:{{ $order->customer_phone }}" class="font-black text-blue-600 hover:underline">
                                    {{ $order->customer_phone }}
                                </a>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400 font-medium">E-Posta:</span>
                                <span class="font-medium text-slate-700">{{ $order->customer_email ?: '-' }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-slate-400 font-medium">Gizlilik:</span>
                                @if($order->is_anonymous)
                                    <span class="text-rose-600 font-black">🕵️ Gizli Gönderici Talebi Var</span>
                                @else
                                    <span class="text-emerald-600 font-bold">Açık Gönderici</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 🌸 6. SİPARİŞ EDİLEN ÇİÇEKLER & SEPET TUTARI -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <h4 class="font-black text-sm text-slate-900">Sipariş Edilen Ürünler</h4>
                            </div>
                            <span class="text-xs font-bold text-slate-500">{{ $order->items->count() }} Kalem</span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-rose-50 overflow-hidden flex-shrink-0 border border-rose-100">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-rose-400">
                                                    <i class="fas fa-spa"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-extrabold text-slate-900">
                                                {{ $item->product->name ?? 'Çiçek Tasarımı' }}
                                            </h5>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $item->quantity }} Adet × ₺{{ number_format($item->price, 2, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-slate-900">
                                        ₺{{ number_format($item->price * $item->quantity, 2, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Finansal Döküm -->
                        <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span>Çiçek &amp; Ürün Toplamı:</span>
                                <span>₺{{ number_format($order->items->sum(fn($i) => $i->price * $i->quantity), 2, ',', '.') }}</span>
                            </div>
                            @if($order->delivery_fee > 0)
                                <div class="flex justify-between text-slate-500">
                                    <span>Teslimat Ücreti:</span>
                                    <span>₺{{ number_format($order->delivery_fee, 2, ',', '.') }}</span>
                                </div>
                            @else
                                <div class="flex justify-between text-emerald-600 font-bold">
                                    <span>Teslimat:</span>
                                    <span>Ücretsiz Teslimat</span>
                                </div>
                            @endif
                            <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black text-slate-900">
                                <span>Genel Toplam:</span>
                                <span class="text-base text-rose-600">₺{{ number_format($order->total_amount, 2, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-400 pt-1">
                                <span>Ödeme Metodu:</span>
                                <span class="font-bold text-slate-700 uppercase">{{ $order->payment_method ?? 'PayTR Kredi Kartı' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
