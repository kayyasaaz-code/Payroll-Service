<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - PayrollApp</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
      @import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap");
      body {
        font-family: "Plus Jakarta Sans", sans-serif;
      }
    </style>
  </head>
  <body class="bg-[#F3F4F6] min-h-screen flex items-center justify-center p-4 md:p-8 antialiased">

    <div class="bg-white w-full max-w-7xl rounded-3xl shadow-xl shadow-slate-300/50 border border-slate-100 p-6 md:p-10 flex flex-col justify-between min-h-[85vh] lg:min-h-[680px]">
      
      <header class="w-full flex justify-between items-center pb-6">
        <div class="flex items-center gap-2">
          <div class="w-10 h-auto rounded flex items-center justify-center text-white font-bold text-xs">
            <img src="{{ asset('asset/logo u.png') }}" alt="Logo" />
          </div>
          <span class="font-bold text-lg text-white bg-[#FED930] rounded-2xl px-4 py-1 tracking-tight">
            Pahin
          </span>
        </div>
      </header>

      <main class="w-full my-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center py-6">
        
        <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
          
          <div class="md:col-span-7 space-y-6">
            <span class="inline-block px-3 py-1 bg-[#08EC71] text-slate-800 text-xs font-bold uppercase tracking-wider rounded-md">
              Urusan Payroll biar minim ribet
            </span>

            <h1 class="text-4xl md:text-5xl font-bold text-black tracking-tight leading-[1.15]">
              Kelola slip gaji <br />
              <span class="text-[#FED930]">seluruh karyawan</span> <br />
              dalam satu panel.
            </h1>

            <p class="text-slate-500 text-base max-w-md leading-relaxed">
              Portal resmi masuk untuk Admin, HRD, dan Karyawan. Akses data
              penggajian, tunjangan, dan potongan secara real-time.
            </p>

            <div class="pt-2 flex items-center gap-3">
              <div class="w-2 h-2 bg-[#5B3FF5] rounded-full animate-pulse"></div>
              <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                Aman • Terenkripsi • Otomatis
              </span>
            </div>
          </div>

          <div class="md:col-span-5 gap-10 hidden md:flex flex-col items-center justify-center relative py-6">
            <div class="absolute -top-2 left-6 text-slate-300 font-bold text-xl select-none">✦</div>
            <div class="absolute bottom-4 right-6 text-slate-300 font-bold text-lg select-none">✦</div>

            <div class="w-40 bg-[#FED930] text-slate-900 font-bold text-center py-3 px-4 rounded-full border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] transform -rotate-6 transition-transform hover:rotate-0 duration-300">
              Friendly
            </div>

            <div class="w-44 bg-[#5B3FF5] text-white font-bold text-center py-3 px-4 rounded-full border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] z-10 transition-transform hover:scale-105 duration-300">
              Teamwork
            </div>

            <div class="w-40 bg-[#08EC71] text-slate-800 font-bold text-center py-3 px-4 rounded-3xl border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] transform rotate-3 transition-transform hover:rotate-0 duration-300">
              Platform
            </div>
          </div>
        </div>

     <div class="lg:col-span-5 flex justify-center lg:justify-end">
    <div class="relative w-full max-w-md">
        
        <div class="absolute inset-x-4 h-full top-4 bg-white/50 border border-slate-100 rounded-3xl shadow-md -z-20 scale-[0.94] opacity-60"></div>
        
        <div class="absolute inset-x-2 h-full top-2 bg-white/80 border border-slate-100 rounded-3xl shadow-lg -z-10 scale-[0.97]"></div>

        <div class="bg-white w-full rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/30 p-8 md:p-10">
            
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Portal Log In</h2>
                <p class="text-slate-400 text-sm mt-1">
                    Silakan masukkan detail akun terdaftar Anda
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-[#94A3B8] uppercase tracking-wider mb-2">
                        Email atau NIK
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="contoh@perusahaan.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-5 py-3.5 bg-[#F8FAFC] border @error('email') border-red-500 @else border-slate-200/60 @enderror rounded-2xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#FED930] focus:bg-white transition duration-200"
                    />
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold text-[#94A3B8] uppercase tracking-wider">
                            Kata Sandi
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-semibold text-blue-500 hover:text-blue-600 transition" href="{{ route('password.request') }}">
                                Lupa?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                            class="w-full px-5 py-3.5 bg-[#F8FAFC] border @error('password') border-red-500 @else border-slate-200/60 @enderror rounded-2xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#FED930] focus:bg-white transition duration-200"
                        />
                        <button
                            type="button"
                            onclick="togglePasswordVisibility()"
                            class="absolute right-5 top-4 text-sm font-medium text-[#94A3B8] hover:text-slate-600 select-none"
                        >
                            Lihat
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center pt-1">
                    <label for="remember_me" class="inline-flex items-center select-none cursor-pointer">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                            class="rounded border-slate-300 text-[#5B3FF5] shadow-sm focus:ring-[#5B3FF5] w-4 h-4"
                        >
                        <span class="ms-2 text-xs text-slate-500 font-medium">Ingat Saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full py-4 text-center bg-[#FBBF24] text-white font-bold text-base rounded-2xl hover:bg-[#08EC71] active:scale-[0.99] shadow-sm transition duration-200 mt-2 block"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="flex items-center mt-8">
                <div class="flex-1 h-px bg-slate-100"></div>
                <span class="px-4 text-[10px] text-[#94A3B8] font-bold uppercase tracking-wider whitespace-nowrap">
                    Belum Punya Akun? 
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-[#3B82F6] hover:text-blue-600 underline font-extrabold ml-0.5">DAFTAR</a> DULU
                    @else
                        <span class="text-[#3B82F6] underline font-extrabold ml-0.5">DAFTAR</span> DULU
                    @endif
                </span>
                <div class="flex-1 h-px bg-slate-100"></div>
            </div>
        </div>
    </div>
</div>
      </main>

      <footer class="w-full text-center pt-6 border-t border-slate-100 text-xs text-slate-400">
        <p>
          &copy; 2026 Upahin Perusahaan |
          <a href="#" class="hover:underline">Kebijakan Privasi</a>
        </p>
      </footer>

    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>
  </body>
</html>