<x-frontend-layout 
    title="Tüm Su Arıtma Cihazları ve Filtre Fiyatları - İstanbul Su Arıtma Marketi" 
    description="Ev ve iş yeri tipi su arıtma cihazları, orijinal filtre takımları, su yumuşatma sistemleri. Kapıda ödeme ve ücretsiz montaj fırsatıyla sipariş verin.">
    <div class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <!-- Başlık + Arama -->
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-gray-900 mb-4">
                    @if(request('search'))
                        "<span class="text-blue-600">{{ request('search') }}</span>" için arama sonuçları
                    @elseif(request('category'))
                        {{ \App\Models\Category::where('slug', request('category'))->value('name') ?? 'Ürünler' }}
                    @else
                        Tüm Ürünler
                    @endif
                    <span class="text-base font-normal text-gray-400 ml-2">({{ $products->total() }} ürün)</span>
                </h1>

                <!-- Arama Çubuğu -->
                <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                    <div class="relative flex-1">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Ürün adı veya özellik ara..."
                            class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 bg-white text-sm focus:outline-none focus:border-blue-400 shadow-sm">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    @if(request('search') || request('category') || request('sort') || request('min_price') || request('max_price'))
                        <a href="{{ route('products.index') }}" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-medium transition-colors whitespace-nowrap">
                            <i class="fas fa-times mr-1"></i> Temizle
                        </a>
                    @endif
                </form>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">

                <!-- Sidebar Filtreler -->
                <aside class="w-full lg:w-64 flex-shrink-0">
                    <form action="{{ route('products.index') }}" method="GET" id="filter-form">
                        @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                        
                        <!-- Kategoriler -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
                            <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Kategoriler</h3>
                            <ul class="space-y-2">
                                <li>
                                    <a href="{{ route('products.index', array_merge(request()->except('category'), [])) }}"
                                       class="flex items-center justify-between text-sm {{ !request('category') ? 'text-blue-600 font-bold' : 'text-gray-600 hover:text-blue-600' }}">
                                        <span>Tümü</span>
                                        <span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ \App\Models\Product::where('is_active', true)->count() }}</span>
                                    </a>
                                </li>
                                @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('products.index', array_merge(request()->except('category'), ['category' => $cat->slug])) }}"
                                       class="flex items-center justify-between text-sm {{ request('category') === $cat->slug ? 'text-blue-600 font-bold' : 'text-gray-600 hover:text-blue-600' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ $cat->products()->where('is_active', true)->count() }}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Fiyat Aralığı -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
                            <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Fiyat Aralığı</h3>
                            <div class="flex gap-2 items-center">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" min="0"
                                    class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-400">
                                <span class="text-gray-400">—</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" min="0"
                                    class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-400">
                            </div>
                            <button type="submit" class="mt-3 w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition-colors">
                                Uygula
                            </button>
                        </div>

                        <!-- Sıralama -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                            <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Sıralama</h3>
                            <div class="space-y-2">
                                @foreach(['newest' => 'En Yeni', 'price_asc' => 'Fiyat: Düşükten Yükseğe', 'price_desc' => 'Fiyat: Yüksekten Düşüğe', 'name' => 'İsme Göre (A-Z)'] as $val => $label)
                                <a href="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => $val])) }}"
                                   class="flex items-center gap-2 text-sm {{ request('sort', 'newest') === $val ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600' }}">
                                    <i class="fas fa-circle text-{{ request('sort', 'newest') === $val ? 'blue-500' : 'gray-200' }} text-xs"></i>
                                    {{ $label }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </aside>

                <!-- Ürün Listesi -->
                <div class="flex-1">
                    @if($compatibleNotice)
                        <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-blue-50 border border-emerald-200/90 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 text-lg shadow-sm">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <div>
                                    <h4 class="text-sm font-black text-gray-900">
                                        "{{ $compatibleNotice }}" Uyumlu Filtre Seçenekleri
                                    </h4>
                                    <p class="text-xs text-gray-600 mt-0.5">
                                        Aşağıdaki üniversal filtre setlerimiz <strong>{{ $compatibleNotice }}</strong> cihazınızla %100 uyumludur. Cihaz modelinizden emin değilseniz WhatsApp hattımızdan anında teyit alabilirsiniz.
                                    </p>
                                </div>
                            </div>
                            <a href="https://wa.me/{{ $siteSettings['whatsapp'] ?? '905013798236' }}?text=Merhaba,%20{{ urlencode($compatibleNotice) }}%20marka%20cihaz%C4%B1m%20i%C3%A7in%20filtre%20bak%C4%B1yorum,%20uyumluluk%20teyidi%20alabilir%20miyim?" target="_blank" class="flex-shrink-0 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all flex items-center gap-2">
                                <i class="fab fa-whatsapp text-sm"></i> WhatsApp Uyum Teyidi
                            </a>
                        </div>
                    @endif

                    @if($products->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                            @foreach($products as $product)
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-all duration-300">
                                    <a href="{{ route('product.show', $product->slug) }}" class="block relative overflow-hidden">
                                        @php
                                            $prodImg = $product->image_path ?: $product->image;
                                        @endphp
                                        @if($prodImg)
                                            <img src="{{ asset('storage/' . $prodImg) }}" 
                                                 alt="{{ $product->name }}"
                                                 loading="lazy"
                                                 decoding="async"
                                                 width="220"
                                                 height="220"
                                                 class="w-full h-44 object-contain p-2 group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-44 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                                                <i class="fas fa-tint text-4xl text-blue-300"></i>
                                            </div>
                                        @endif
                                        <div class="absolute top-2 left-2 flex flex-col gap-1 z-10">
                                            @if($product->created_at->gt(now()->subDays(14)))
                                                <span class="bg-blue-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full shadow">YENİ</span>
                                            @endif
                                            @if($product->has_gift && (($siteSettings['gift_promo_active'] ?? '1') == '1'))
                                                <span class="bg-gradient-to-r from-purple-600 to-pink-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full shadow flex items-center gap-1">
                                                    <i class="fas fa-gift"></i> + Hediye
                                                </span>
                                            @endif
                                        </div>
                                        @if($product->discount_percent)
                                            <span class="absolute top-2 right-2 bg-gradient-to-r from-rose-600 to-red-600 text-white text-[10px] font-black px-2 py-0.5 rounded-full shadow">
                                                %{{ $product->discount_percent }} İNDİRİM
                                            </span>
                                        @endif
                                    </a>
                                    <div class="p-3">
                                        <h3 class="text-sm font-semibold text-gray-800 mb-1 line-clamp-2 leading-tight">
                                            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-blue-600">{{ $product->name }}</a>
                                        </h3>
                                        <div class="flex items-center justify-between mt-2">
                                            <div>
                                                @if($product->campaign_price)
                                                    <span class="text-base font-bold text-red-600">{{ number_format($product->campaign_price, 0, ',', '.') }} ₺</span>
                                                    <span class="text-xs text-gray-400 line-through ml-1">{{ number_format($product->price, 0, ',', '.') }} ₺</span>
                                                @else
                                                    <span class="text-base font-bold text-blue-600">{{ number_format($product->price, 0, ',', '.') }} ₺</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="w-8 h-8 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition-colors shadow-sm">
                                                    <i class="fas fa-cart-plus text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Sayfalama -->
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-20">
                            <i class="fas fa-search text-5xl text-gray-200 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-500 mb-2">Sonuç Bulunamadı</h3>
                            <p class="text-gray-400 mb-6">Arama kriterlerinizi değiştirip tekrar deneyin.</p>
                            <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                                Tüm Ürünleri Gör
                            </a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-frontend-layout>
