<x-frontend-layout title="Projelerimiz & Portföy">
    <!-- Bütünleşik Portföy Alanı (Doğrudan Arka Plana Gömülü) -->
    <div class="relative bg-slate-950 min-h-[75vh] py-12 sm:py-20 text-white overflow-hidden">
        <!-- Arka Plan Ambient Işıkları -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-indigo-600/10 via-purple-600/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-24 right-10 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb Gezinme -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-400 font-medium mb-6">
                <a href="/" class="hover:text-indigo-400 transition-colors">Ana Sayfa</a>
                <span class="text-slate-600">/</span>
                <span class="text-slate-200 font-semibold truncate">Projelerimiz</span>
            </nav>

            <div class="text-center max-w-3xl mx-auto mb-12">
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">Projelerimiz</h1>
                <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
                    Tamamlanan ve devam eden projelerimizi inceleyebilir, hayalinizdeki proje için bizimle hemen iletişime geçebilirsiniz.
                </p>
                
                @if($categories->count() > 0)
                    <div class="mt-8 flex flex-wrap justify-center gap-2">
                        <a href="{{ route('projects.index') }}" 
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !request('category') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'bg-slate-900/90 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-800' }}">
                            Tümü
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('projects.index', ['category' => $cat]) }}" 
                                class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('category') === $cat ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'bg-slate-900/90 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-800' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($projects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($projects as $project)
                        <div class="bg-slate-900/90 rounded-3xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 shadow-xl transition-all duration-300 flex flex-col group hover:-translate-y-1">
                            <div class="relative h-64 overflow-hidden bg-gradient-to-br from-slate-950 via-[#0b1222] to-slate-950 border-b border-slate-800/80 pt-12 pb-12 px-8 flex items-center justify-center">
                                @if($project->featured_image_url)
                                    <img src="{{ $project->featured_image_url }}" alt="{{ $project->title }}" class="max-h-full max-w-full w-auto h-auto object-contain rounded-2xl group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-indigo-400">
                                        <i class="fas fa-layer-group text-4xl opacity-50"></i>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-slate-900/90 backdrop-blur-md text-[11px] font-black rounded-full text-indigo-300 border border-white/10">
                                        {{ $project->status }}
                                    </span>
                                </div>
                                @if($project->location)
                                    <div class="absolute bottom-4 left-4">
                                        <span class="px-3 py-1 bg-slate-950/85 backdrop-blur-md text-[11px] font-semibold rounded-full text-white flex items-center gap-1.5 border border-white/10">
                                            <i class="fas fa-globe text-indigo-400"></i> {{ $project->location }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-wider">{{ $project->category ?? 'Proje' }}</span>
                                    <h3 class="text-xl font-black text-white mt-1 group-hover:text-indigo-400 transition-colors">
                                        <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a>
                                    </h3>
                                    <p class="text-slate-300 text-xs sm:text-sm mt-2 line-clamp-3 font-normal leading-relaxed">
                                        {{ $project->summary }}
                                    </p>
                                </div>
                                <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-black text-indigo-400 hover:text-cyan-400 flex items-center gap-1 transition">
                                        Detayları İncele <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp'] ?? '905321112233') }}?text={{ urlencode('Merhaba, ' . $project->title . ' projesi hakkında bilgi ve teklif almak istiyorum.') }}" target="_blank" class="p-2 bg-emerald-950/60 text-emerald-400 hover:bg-emerald-600 hover:text-white border border-emerald-800/40 rounded-xl text-xs font-bold transition-all" title="WhatsApp'tan Bilgi Al">
                                        <i class="fab fa-whatsapp text-sm"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $projects->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-slate-900/80 rounded-3xl border border-slate-800 p-8 max-w-xl mx-auto text-white">
                    <div class="w-16 h-16 bg-indigo-950 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl border border-indigo-800/50">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="text-lg font-black text-white">Henüz Proje Eklenmedi</h3>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-sm mx-auto">Yönetim panelinden projelerinizi ekleyerek portföyünüzü burada sergileyebilirsiniz.</p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-4 inline-block px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-md transition">
                            Yönetim Paneline Git
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </div>
</x-frontend-layout>
