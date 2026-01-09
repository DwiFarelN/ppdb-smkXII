<x-guest-layout>
    <div class="min-h-screen w-full flex items-center justify-center p-4 md:p-10 relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-yellow-400/10 blur-[120px] rounded-full"></div>

        <div class="max-w-[420px] w-full relative z-10">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-yellow-400 rounded-2xl flex items-center justify-center font-black text-black text-xl mx-auto mb-4 shadow-[0_0_30px_rgba(250,204,21,0.2)]">A1</div>
                <h2 class="text-2xl font-black uppercase italic tracking-tight">SMKS ANTARTIKA 1 <span class="text-yellow-400">SIDOARJO</span></h2>
                <p class="text-zinc-500 text-xs mt-1 uppercase tracking-widest font-bold">Portal Pendaftaran</p>
            </div>

            <div class="bg-zinc-900/80 p-8 rounded-[2rem] border border-white/5 backdrop-blur-2xl">
                
                @if (session('status'))
                    <div class="mb-4 bg-yellow-400/10 border border-yellow-400/20 text-yellow-400 text-[10px] uppercase tracking-widest font-bold p-3 rounded-xl text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <div>
                        <input type="email" name="email" required placeholder="Email Address" class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 text-white text-sm focus:border-yellow-400 focus:ring-0 transition-all">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                    </div>

                    <div>
                        <input type="password" name="password" required placeholder="Password" class="w-full bg-black/50 border border-white/10 rounded-xl px-5 py-4 text-white text-sm focus:border-yellow-400 focus:ring-0 transition-all">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                    </div>

                    <button type="submit" class="w-full py-4 bg-yellow-400 text-black font-black uppercase text-[10px] tracking-[0.2em] rounded-xl hover:bg-yellow-300 transition-all active:scale-95">
                        Masuk Sekarang
                    </button>
                </form>
            </div>

            <p class="text-center mt-6 text-zinc-500 text-xs font-medium">
                Belum punya akun? <a href="{{ route('register') }}" class="text-yellow-400 font-bold hover:underline">Daftar</a>
            </p>
        </div>
    </div>
</x-guest-layout>