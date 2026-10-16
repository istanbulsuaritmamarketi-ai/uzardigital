<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Yeni Banner / Kampanya Ekle</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Banner Pozisyonu *</label>
                            <select name="position" class="w-full border-gray-300 rounded shadow-sm text-sm" required>
                                <option value="hero_main">Ana Sayfa Sol Büyük Banner (Öne Çıkanlar)</option>
                                <option value="hero_side_top">Ana Sayfa Sağ Üst Banner (Çok Satanlar vb.)</option>
                                <option value="hero_side_bottom">Ana Sayfa Sağ Alt Banner (Orkide / Özel Kategori)</option>
                                <option value="slider">Genel Slider / Tanıtım</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Görsel *</label>
                            <input type="file" name="image" class="w-full border-gray-300 rounded text-sm" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ana Başlık</label>
                            <input type="text" name="title" placeholder="Örn: ÖNE ÇIKANLARI veya Çok Satanlar" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Üst / Alt Başlık</label>
                            <input type="text" name="subtitle" placeholder="Örn: EKİM AYININ veya Çiçekler Taze, Fırsatlar Büyük" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sarı Rozet Metni</label>
                            <input type="text" name="badge" placeholder="Örn: Sürpriz İndirimler veya 90 Dakikada Kapında" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Buton Metni</label>
                            <input type="text" name="button_text" placeholder="Örn: Alışverişe Başla veya Hemen İncele" value="Hemen İncele" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teslimat Rozeti (Sol Banner İçin)</label>
                            <input type="text" name="delivery_badge" placeholder="Örn: EN GEÇ 60-90 DAKİKADA KAPINDA" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori / Açıklama Etiketi (Mavi Kapsül)</label>
                        <input type="text" name="category_tag" placeholder="Örn: Teraryum, Papatya ve Gül kategorilerinde" class="w-full border-gray-300 rounded shadow-sm text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Yönlendirme Linki (URL)</label>
                            <input type="text" name="link_url" placeholder="/urunler veya /kategori/guller" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sıra No</label>
                            <input type="number" name="order" value="0" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-700 font-semibold">Aktif (Sitede Görünsün)</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded shadow">Kaydet</button>
                        <a href="{{ route('admin.banners.index') }}" class="text-gray-600 hover:underline text-sm">İptal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
