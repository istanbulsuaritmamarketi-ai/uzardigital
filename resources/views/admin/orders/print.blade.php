<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siparis-{{ $order->order_number }} - {{ config('app.name', 'Yiğit Ajans Core') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 sm:p-8 text-gray-800">

    <!-- Yazdır & Geri Butonları -->
    <div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-bold text-gray-600 hover:text-gray-900 bg-white px-4 py-2 rounded-xl shadow-sm border">
            &larr; Siparişe Dön
        </a>
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-xl shadow text-sm flex items-center gap-2">
            🖨️ Sayfayı Yazdır (A4 / PDF)
        </button>
    </div>

    <!-- A4 Fatura / Sipariş Fişi Kağıdı -->
    <div class="max-w-3xl mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-md border border-gray-200">
        
        <!-- Üst Başlık & Firma Bilgileri -->
        <div class="flex justify-between items-start border-b pb-8">
            <div>
                <h1 class="text-2xl font-black text-blue-900 tracking-tight">İSTANBUL SU ARITMA MARKETİ</h1>
                <p class="text-xs text-gray-500 mt-1">Yetkili Satış & Teknik Servis Hizmetleri</p>
                <p class="text-xs text-gray-500">İstanbul / Türkiye | www.istanbulsuaritmamarketi.com</p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-blue-50 text-blue-800 text-xs font-extrabold px-3 py-1 rounded-lg border border-blue-200 mb-1">
                    SİPARİŞ MAKBUZU
                </span>
                <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
                <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d F Y - H:i') }}</p>
            </div>
        </div>

        <!-- Müşteri ve Teslimat Bilgisi -->
        <div class="grid grid-cols-2 gap-8 my-8 text-xs leading-relaxed">
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <h3 class="font-bold text-gray-900 uppercase text-[11px] mb-2 text-blue-900">Müşteri Bilgileri</h3>
                <p><strong class="text-gray-700">Adı Soyadı:</strong> {{ $order->customer_name }}</p>
                <p><strong class="text-gray-700">Telefon:</strong> {{ $order->customer_phone }}</p>
                <p><strong class="text-gray-700">Bölge/İlçe:</strong> {{ $order->region->name ?? 'Belirtilmemiş' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <h3 class="font-bold text-gray-900 uppercase text-[11px] mb-2 text-blue-900">Teslimat & Ödeme</h3>
                <p><strong class="text-gray-700">Açık Adres:</strong> {{ $order->address }}</p>
                <p><strong class="text-gray-700">Ödeme Şekli:</strong> Kapıda Ödeme (Nakit / POS)</p>
                <p><strong class="text-gray-700">Sipariş Durumu:</strong> {{ $order->status }}</p>
            </div>
        </div>

        <!-- Sipariş Kalemleri Tablosu -->
        <div class="mb-8 overflow-hidden rounded-xl border border-gray-200">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-100 text-gray-600 uppercase text-[10px] font-bold">
                    <tr>
                        <th class="p-3">#</th>
                        <th class="p-3">Ürün Açıklaması</th>
                        <th class="p-3 text-center">Adet</th>
                        <th class="p-3 text-right">Birim Fiyat</th>
                        <th class="p-3 text-right">Toplam Tutar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $idx => $item)
                        <tr>
                            <td class="p-3 text-gray-400">{{ $idx + 1 }}</td>
                            <td class="p-3 font-bold text-gray-900">{{ $item->product->name ?? 'Ürün' }}</td>
                            <td class="p-3 text-center font-bold">{{ $item->quantity }}</td>
                            <td class="p-3 text-right">{{ number_format($item->unit_price, 2, ',', '.') }} TL</td>
                            <td class="p-3 text-right font-bold text-blue-900">{{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }} TL</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Toplam & Dipnot -->
        <div class="flex justify-between items-end border-t pt-6">
            <div class="text-[11px] text-gray-500 space-y-1 max-w-sm">
                <p>• Bu belge teslimat ve garanti takibi amacıyla düzenlenmiştir.</p>
                <p>• İstanbul içi teknik servis ve filtre değişimleri için müşteri hizmetlerimizle irtibata geçebilirsiniz.</p>
            </div>
            <div class="text-right space-y-1">
                <div class="text-xs text-gray-500">Montaj & Teslimat: <span class="text-emerald-600 font-bold">ÜCRETSİZ</span></div>
                <div class="text-sm text-gray-600">Toplam Tutar:</div>
                <div class="text-2xl font-black text-blue-900">{{ number_format($order->total_amount, 2, ',', '.') }} TL</div>
            </div>
        </div>

        <!-- İmza Alanı -->
        <div class="grid grid-cols-2 gap-8 mt-12 pt-8 border-t border-dashed text-center text-xs text-gray-500">
            <div>
                <p class="font-bold text-gray-700">Teslim Eden (Firma)</p>
                <div class="h-14"></div>
                <p class="border-t pt-1">İmza / Kaşe</p>
            </div>
            <div>
                <p class="font-bold text-gray-700">Teslim Alan (Müşteri)</p>
                <div class="h-14"></div>
                <p class="border-t pt-1">İmza</p>
            </div>
        </div>

    </div>

</body>
</html>
