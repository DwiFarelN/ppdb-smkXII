<x-app-layout>
    <div class="max-w-4xl">
        <div class="mb-10">
            <h1 class="text-4xl font-black text-white italic uppercase tracking-tighter">
                Pengaturan <span class="text-yellow-400">Akun</span>
            </h1>
            <p class="text-zinc-500 mt-2 font-medium">Kelola informasi profil dan keamanan kata sandi Anda.</p>
        </div>

        <div class="space-y-8">
            <div class="p-8 bg-zinc-900 border border-zinc-800 rounded-[2.5rem] shadow-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-8 bg-zinc-900 border border-zinc-800 rounded-[2.5rem] shadow-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-8 bg-red-900/10 border border-red-900/20 rounded-[2.5rem]">
                <div class="max-w-xl text-white">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>