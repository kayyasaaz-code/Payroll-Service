<x-guest-layout>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="min-h-screen bg-white text-gray-950 flex flex-col items-center justify-center p-4 md:p-8" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        
        <div class="w-full max-w-md bg-white border-2 border-black rounded-3xl p-6 md:p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
            
            <header class="mb-8 text-center sm:text-left">
                <h1 class="text-2xl font-black tracking-tight text-gray-950">
                    Atur Ulang <span class="text-[#5B3BFF]">Kata Sandi</span>
                </h1>
                <p class="text-xs md:text-sm text-gray-500 font-semibold mt-1">
                    Silakan masukkan kata sandi baru Anda di bawah ini.
                </p>
            </header>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-black text-gray-900 tracking-wide block">
                        {{ __('Email Anda') }}
                    </label>
                    <div class="bg-white p-3 rounded-xl border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus-within:translate-y-0.5 focus-within:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all">
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="{{ old('email', $request->email) }}" 
                            required 
                            autofocus 
                            autocomplete="username"
                            class="bg-transparent text-sm w-full border-none outline-none focus:ring-0 placeholder-gray-400 text-gray-900 font-semibold p-0"
                            placeholder="nama@perusahaan.com"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs font-bold text-red-500" />
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-black text-gray-900 tracking-wide block">
                        {{ __('Kata Sandi Baru') }}
                    </label>
                    <div class="bg-white p-3 rounded-xl border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus-within:translate-y-0.5 focus-within:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all">
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            class="bg-transparent text-sm w-full border-none outline-none focus:ring-0 placeholder-gray-400 text-gray-900 font-semibold p-0"
                            placeholder="••••••••"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs font-bold text-red-500" />
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-black text-gray-900 tracking-wide block">
                        {{ __('Konfirmasi Kata Sandi Baru') }}
                    </label>
                    <div class="bg-white p-3 rounded-xl border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus-within:translate-y-0.5 focus-within:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all">
                        <input 
                            id="password_confirmation" 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            class="bg-transparent text-sm w-full border-none outline-none focus:ring-0 placeholder-gray-400 text-gray-900 font-semibold p-0"
                            placeholder="••••••••"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs font-bold text-red-500" />
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-[#5B3BFF] hover:bg-black text-white font-black px-6 py-3.5 rounded-xl flex items-center justify-center gap-2 transition-all whitespace-nowrap group border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:translate-y-0.5 active:shadow-none"
                    >
                        {{ __('Simpan Kata Sandi') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>