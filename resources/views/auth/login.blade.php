<x-guest-layout>
    <div class="space-y-6">
        
        <!-- Başlık & Karşılama -->
        <div class="text-center space-y-2">
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                Giriş Yap
            </h2>
            <p class="text-xs text-gray-500 max-w-sm mx-auto">
                Yönetim veya müşteri panelinize erişmek için lütfen giriş yapın.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Yönetici Giriş Bilgileri Kartı -->
        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fas fa-shield-alt text-theme-primary"></i> Stüdyo Yönetici Erişimi
                </span>
                <button type="button" 
                        onclick="document.getElementById('login').value='admin@uzardigital.com'; document.getElementById('password').value='Uzar2026!';"
                        class="text-[11px] font-bold text-theme-primary hover:underline flex items-center gap-1 cursor-pointer">
                    <i class="fas fa-magic text-[10px]"></i> Hızlı Doldur
                </button>
            </div>
            <div class="text-[11px] text-slate-600 flex flex-col sm:flex-row sm:items-center justify-between gap-1 pt-1 border-t border-slate-200/60 font-mono">
                <span>E-posta: <strong class="text-slate-900">admin@uzardigital.com</strong></span>
                <span>Şifre: <strong class="text-slate-900">Uzar2026!</strong></span>
            </div>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs font-bold space-y-1">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Telefon veya E-posta -->
            <div>
                <label for="login" class="block text-xs font-bold text-gray-700 mb-1">
                    Telefon Numarası veya E-Posta
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-user-circle text-xs"></i>
                    </div>
                    <input id="login" type="text" name="login" value="{{ old('login', old('email')) }}" required autofocus
                           placeholder="05xx xxx xx xx veya e-posta"
                           class="w-full pl-9 text-xs font-bold py-2.5 px-3.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-theme-primary focus:border-theme-primary">
                </div>
            </div>

            <!-- Şifre -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-bold text-gray-700">
                        Şifreniz
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-[11px] font-medium text-theme-primary hover:underline" href="{{ route('password.request') }}">
                            Şifremi unuttum?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-lock text-xs"></i>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Şifrenizi girin"
                           class="w-full pl-9 text-xs py-2.5 px-3.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-theme-primary focus:border-theme-primary">
                </div>
            </div>

            <!-- Beni Hatırla -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded-md border-gray-300 text-theme-primary shadow-xs focus:ring-theme-primary" name="remember">
                    <span class="ms-2 text-xs text-gray-600 font-medium">Beni hatırla</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full bg-theme-primary hover:bg-theme-primary-hover text-white font-black text-xs py-3.5 px-4 rounded-xl shadow-lg transition-all transform active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
                <i class="fas fa-sign-in-alt"></i> Giriş Yap
            </button>
        </form>

        <!-- Kayıt Ol Linki -->
        @if(Route::has('register'))
        <div class="pt-4 border-t border-gray-100 text-center space-y-2">
            <p class="text-xs text-gray-500">
                Henüz bir hesabınız yok mu?
            </p>
            <a href="{{ route('register') }}" 
               class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-gray-50 hover:bg-theme-light text-gray-800 hover:text-theme-primary font-black text-xs rounded-xl border border-gray-200 transition-colors">
                <i class="fas fa-user-plus"></i> Hesap Oluştur
            </a>
        </div>
        @endif

    </div>
</x-guest-layout>
