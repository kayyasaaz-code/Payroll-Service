<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title ?? 'Payroll App' }}</title>
  
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">


   <div class="flex min-h-screen">

{{-- ===== SIDEBAR ===== --}}
<aside class="w-72 bg-white flex flex-col min-h-screen relative overflow-hidden select-none">
    
    <div class="flex-1 bg-[#316479] m-3 mr-0 rounded-l-[2.5rem] shadow-2xl flex flex-col justify-between text-white relative overflow-hidden border-y border-l border-[#254d5e]">
        
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

        <div>
            <div class="bg-white pt-5 pb-6 pl-7 rounded-bl-[2.5rem] flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-auto flex items-center justify-center">
                        <img src="{{ asset('asset/logo u.png') }}" alt="Logo" class="w-full h-auto" />
                    </div>
                    <span class="font-extrabold text-lg text-slate-900 bg-[#FED930] rounded-2xl px-3.5 py-1 tracking-tight shadow-sm shadow-[#FED930]/30">
                        Pahin
                    </span>
                </div>
            </div>

            {{-- TOMBOL UTAMA: "Tambah Data Baru" --}}
            <div class="px-5 pt-6">
                <a href="{{ route('karyawan.index') }}" 
                   class="w-full flex items-center justify-center gap-3 bg-white text-[#316479] font-bold text-sm py-3.5 px-5 rounded-2xl shadow-md hover:bg-[#FED930] hover:text-slate-900 hover:scale-[1.01] active:scale-[0.99] transition duration-200">
                    <svg class="w-5 h-5 text-[#316479] group-hover:text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data Baru
                </a>
            </div>

            {{-- LINK NAVIGASI MENU --}}
            <nav class="px-4 pt-8 space-y-1">
                <p class="text-[10px] font-bold text-teal-200/60 uppercase tracking-widest pl-4 mb-3">Menu Utama</p>

                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3.5 px-4 py-3 rounded-xl text-sm font-semibold transition duration-150
                          {{ request()->routeIs('dashboard') ? 'bg-white text-[#316479] shadow-md' : 'text-teal-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-[#FED930]' : 'text-teal-200/70 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('karyawan.index') }}"
                   class="group flex items-center gap-3.5 px-4 py-3 rounded-xl text-sm font-semibold transition duration-150
                          {{ request()->routeIs('karyawan.*') ? 'bg-white text-[#316479] shadow-md' : 'text-teal-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('karyawan.*') ? 'text-[#FED930]' : 'text-teal-200/70 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Data Karyawan
                </a>

                <a href="{{ route('gaji.index') }}"
                   class="group flex items-center gap-3.5 px-4 py-3 rounded-xl text-sm font-semibold transition duration-150
                          {{ request()->routeIs('gaji.*') ? 'bg-white text-[#316479] shadow-md' : 'text-teal-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('gaji.*') ? 'text-[#FED930]' : 'text-teal-200/70 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                    </svg>
                    Cek Slip Gaji
                </a>
            </nav>
        </div>

{{-- ringkasan berkas --}}
        <div class="p-4 space-y-4">
            
            {{-- <div class="bg-white/10 rounded-2xl p-4 border border-white/10 space-y-3">
                <div class="flex items-center gap-2 text-xs font-bold text-teal-200/80 tracking-wide uppercase">
                    <svg class="w-4 h-4 text-[#FED930]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ringkasan Berkas
                </div>
                
                <div class="space-y-1">
                    <div class="flex justify-between text-[11px] text-teal-100/80 font-medium">
                        <span>Slip Gaji Terbit Bulan Ini</span>
                        <span class="font-bold text-white">42/50 Karyawan</span>
                    </div>
                    <div class="w-full h-1.5 bg-black/20 rounded-full overflow-hidden">
                        <div class="h-full bg-[#75F189] rounded-full" style="width: 84%"></div>
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between text-[11px] text-teal-100/80 font-medium">
                        <span>Limit Database Cloud</span>
                        <span class="font-bold text-white">12.5 MB / 100 MB</span>
                    </div>
                    <div class="w-full h-1.5 bg-black/20 rounded-full overflow-hidden">
                        <div class="h-full bg-[#FED930] rounded-full" style="width: 12.5%"></div>
                    </div>
                </div>
            </div> --}}

            {{-- USER INFO & PROFILE LOGOUT --}}
            <div class="pt-3 border-t border-white/10 flex flex-col gap-3">
                <div class="flex items-center gap-3 pl-1">
                    <div class="w-9 h-9 rounded-xl bg-white text-[#316479] flex items-center justify-center font-extrabold text-sm shadow-sm ring-4 ring-white/10">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-[#FED930] font-semibold mt-0.5">{{ auth()->user()->role_as == 0 ? 'Super Admin' : 'Karyawan' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2.5 bg-red-500/20 hover:bg-red-500 text-red-200 hover:text-white text-xs font-bold rounded-xl transition duration-150 border border-red-500/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar Aplikasi
                    </button>
                </form>
            </div>

        </div>
    </div>
</aside>
{{-- ===== END SIDEBAR ===== --}}


{{-- ===== MAIN CONTENT ===== --}}
<div class="flex-1 flex flex-col">

    
<div class="flex-1 flex flex-col min-w-0 bg-[#F8FAFC]">
    
    {{-- TOPBAR: MEMANJANG & NEMPEL MEPET --}}
    <header class="h-20 bg-white border-t mt-3  border-[#124E60] border-b-2 rounded-r-[2.5rem] flex items-center justify-between px-10 py-6 shadow-sm">
        
        <div class="flex items-center">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                {{ $title ?? 'Dashboard' }}
            </h1>
        </div>

        <div class="flex items-center gap-2 bg-slate-50 border border-slate-200/50 rounded-xl px-4 py-2 mr-4">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-xs font-semibold text-slate-600">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>

    </header>
           {{-- Page Content --}}
           <main class="flex-1 p-6 overflow-auto">
               @yield('content')
           </main>


       </div>
       {{-- ===== END MAIN CONTENT ===== --}}


   </div>


</body>
</html>