<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB | SMKS Antartika 1 Sidoarjo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Custom warna navigasi slider */
        .swiper-button-next, .swiper-button-prev { color: #facc15 !important; }
        .swiper-pagination-bullet { background: #52525b !important; }
        .swiper-pagination-bullet-active { background: #facc15 !important; }
        
        /* Smooth Scroll */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-[#050505] text-white">

    <nav class="fixed w-full z-50 bg-black/50 backdrop-blur-lg border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="font-black tracking-tighter text-xl uppercase italic">SMKS ANTARTIKA<span class="text-yellow-400">1 SIDOARJO</span></span>
            </div>
            <div class="flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-yellow-400 text-black font-bold rounded-full text-sm transition-transform hover:scale-105">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 text-zinc-400 font-bold text-sm hover:text-white transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-white text-black font-bold rounded-full text-sm transition-transform hover:scale-105">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-yellow-400/10 via-transparent to-transparent"></div>
        
        <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
            <span class="px-4 py-1.5 rounded-full border border-yellow-400/30 text-yellow-400 text-[10px] font-black uppercase tracking-[0.2em] mb-6 inline-block bg-yellow-400/5">
                Penerimaan Peserta Didik Baru 2026/2027
            </span>
            <h1 class="text-6xl md:text-8xl font-black italic uppercase tracking-tighter leading-[0.9]">
                Membangun Masa Depan <br> <span class="text-yellow-400">Teknologi Bangsa.</span>
            </h1>
            <p class="text-zinc-400 mt-8 max-w-2xl mx-auto text-lg font-medium leading-relaxed">
                Bergabunglah bersama SMKS Antartika 1 Sidoarjo. Sekolah pencetak tenaga ahli profesional yang siap kerja di industri global.
            </p>
            <div class="mt-12 flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-10 py-5 bg-yellow-400 text-black font-black uppercase text-xs tracking-widest rounded-2xl shadow-[0_20px_40px_rgba(250,204,21,0.2)] hover:shadow-yellow-400/40 transition-all">Mulai Pendaftaran</a>
                <a href="#jurusan" class="px-10 py-5 bg-zinc-900 text-white font-black uppercase text-xs tracking-widest rounded-2xl border border-white/5 hover:bg-zinc-800 transition-all">Lihat Jurusan</a>
                <a href="{{ route('pengumuman') }}" class="px-10 py-5 bg-zinc-800 text-yellow-400 font-black uppercase text-xs tracking-widest rounded-2xl border border-yellow-400/30 hover:bg-yellow-400 hover:text-black transition-all">Lihat Pengumuman</a>
            </div>

            @if(!empty($gelombangAktif) || !empty($promoAktif))
                <div class="mt-8 flex flex-col md:flex-row gap-6 justify-center items-start">
                    @if(!empty($gelombangAktif))
                        <div class="px-6 py-4 bg-zinc-900/70 rounded-2xl border border-white/5 text-left max-w-md">
                            <div class="text-xs text-zinc-400 uppercase font-black tracking-widest">Gelombang Aktif</div>
                            <div class="text-lg font-black text-white">{{ $gelombangAktif->nama_gelombang }}</div>
                            <div class="text-sm text-zinc-400">{{ $gelombangAktif->tanggal_mulai }} &ndash; {{ $gelombangAktif->tanggal_selesai }}</div>
                            <div class="text-sm text-yellow-400 font-black mt-2">Biaya: Rp {{ number_format($gelombangAktif->biaya,0,',','.') }}</div>
                        </div>
                    @endif

                    @if(!empty($promoAktif))
                        <div class="px-6 py-4 bg-green-900/70 rounded-2xl border border-green-700/30 text-left max-w-md">
                            <div class="text-xs text-green-200 uppercase font-black tracking-widest">Promo Aktif</div>
                            <div class="text-lg font-black text-white">{{ $promoAktif->nama_promo }}</div>
                            @if($promoAktif->deskripsi)
                                <div class="text-sm text-green-200">{{ $promoAktif->deskripsi }}</div>
                            @endif
                            <div class="text-sm text-yellow-400 font-black mt-2">
                                @if($promoAktif->tipe == 'percent')
                                    {{ $promoAktif->nilai }}% off
                                @else
                                    Potongan Rp {{ number_format($promoAktif->nilai,0,',','.') }}
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Quick stats and announcements preview --}}
    <section class="py-16 bg-[#040404]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5 text-center">
                    <div class="text-zinc-400 text-xs uppercase font-black tracking-widest">Total Pendaftar</div>
                    <div class="text-3xl font-black text-white mt-2">{{ number_format($totalPendaftar ?? 0) }}</div>
                </div>
                <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5 text-center">
                    <div class="text-zinc-400 text-xs uppercase font-black tracking-widest">Jurusan</div>
                    <div class="text-3xl font-black text-white mt-2">{{ $totalJurusan ?? 0 }}</div>
                </div>
                <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5 text-center">
                    <div class="text-zinc-400 text-xs uppercase font-black tracking-widest">Promo Aktif</div>
                    <div class="text-3xl font-black text-white mt-2">{{ $activePromos ?? 0 }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <h3 class="text-xl font-black mb-4">Pengumuman Terbaru</h3>
                    <div class="space-y-4">
                        @forelse($recentAnnouncements as $a)
                            <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-lg font-bold">{{ $a->title }}</h4>
                                        <p class="text-zinc-400 text-sm">{{ optional($a->date)->format('Y-m-d') }}</p>
                                    </div>
                                    <a href="{{ route('pengumuman') }}" class="text-yellow-400 font-bold">Baca</a>
                                </div>
                                <p class="text-zinc-300 mt-3 line-clamp-3">{!! 
                                    \Illuminate\Support\Str::limit(strip_tags($a->body), 200) 
                                    !!}</p>
                            </div>
                        @empty
                            <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5 text-zinc-400">Belum ada pengumuman.</div>
                        @endforelse
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-black mb-4">Hubungi Sekolah</h3>
                    <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5 text-zinc-300">
                        <p class="font-bold text-white">Alamat</p>
                        <p class="text-zinc-400 text-sm">{{ $contact['address'] ?? '' }}</p>
                        <p class="font-bold text-white mt-4">Telepon</p>
                        <p class="text-zinc-400 text-sm">{{ $contact['phone'] ?? '' }}</p>
                        <p class="font-bold text-white mt-4">Email</p>
                        <p class="text-zinc-400 text-sm">{{ $contact['email'] ?? '' }}</p>
                        <a href="tel:{{ $contact['phone'] ?? '' }}" class="mt-4 inline-block bg-yellow-400 text-black px-4 py-2 rounded font-bold">Hubungi Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="jurusan" class="py-32 bg-[#080808] overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-4xl font-black uppercase italic tracking-tighter">Program <span class="text-yellow-400">Keahlian</span></h2>
                    <p class="text-zinc-500 mt-2">Geser untuk melihat kompetensi keahlian kami.</p>
                </div>
            </div>

            <div class="swiper mySwiper pb-16">
                <div class="swiper-wrapper">
                    @foreach($jurusans as $j)
                    <div class="swiper-slide h-auto">
                        <div class="group p-8 bg-zinc-900/50 border border-white/5 rounded-[2.5rem] hover:border-yellow-400/50 transition-all duration-500 h-full flex flex-col">
                            <div class="w-12 h-12 bg-zinc-800 rounded-2xl flex items-center justify-center text-yellow-400 mb-6 group-hover:bg-yellow-400 group-hover:text-black transition-colors">
                                <span class="font-black text-xs">{{ $j->singkatan }}</span>
                            </div>
                            <h3 class="text-xl font-black uppercase italic mb-4">{{ $j->nama_jurusan }}</h3>
                            <p class="text-zinc-500 text-sm leading-relaxed mb-6 flex-grow">
                                Mempelajari keahlian mendalam di bidang {{ $j->nama_jurusan }} dengan kurikulum berbasis industri di SMKS Antartika 1 Sidoarjo.
                            </p>
                            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 border-t border-white/5 pt-6">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                Kuota: {{ $j->kuota }} Siswa — Sisa: {{ $j->remaining_slots }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="flex justify-center items-center gap-6 mt-10">
                    <div class="swiper-button-prev !static !w-12 !h-12 bg-zinc-900 border border-white/5 rounded-full after:!text-sm hover:bg-yellow-400 hover:text-black transition-all"></div>
                    <div class="swiper-pagination !static !w-auto"></div>
                    <div class="swiper-button-next !static !w-12 !h-12 bg-zinc-900 border border-white/5 rounded-full after:!text-sm hover:bg-yellow-400 hover:text-black transition-all"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="py-16 bg-[#050505] border-t border-white/5">
        <div class="max-w-4xl mx-auto px-6">
            <h3 class="text-2xl font-black mb-6">Pertanyaan Umum</h3>
            <div class="space-y-3">
                @foreach($faqs as $f)
                    <details class="bg-zinc-900 p-4 rounded-lg">
                        <summary class="font-bold cursor-pointer">{{ $f['q'] }}</summary>
                        <div class="mt-2 text-zinc-300">{{ $f['a'] }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="py-12 border-t border-white/5 text-center">
        <p class="text-zinc-600 text-xs font-bold uppercase tracking-widest">
            &copy; 2026 SMKS Antartika 1 Sidoarjo. All Rights Reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            centeredSlides: false,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    </script>

</body>
</html>