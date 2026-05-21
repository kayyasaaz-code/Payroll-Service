@extends('layouts.app')

@section('content')
<div class="p-8 bg-[#f3f4f9] min-h-screen font-sans">
    
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800">Dashboard Overview</h1>
            <p class="text-slate-500 font-medium">Sistem pemantauan data payroll dan analisis keuangan</p>
        </div>
        <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
            <span class="w-3 h-3 bg-purple-500 rounded-full animate-pulse"></span>
            <span class="font-bold text-slate-700">{{ $periodeAktif }}</span>
        </div>
    </div>

    {{-- BARIS 1: 4 CARD FOLDER (USER FAVORITE) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
        {{-- Card 1 --}}
        <div class="relative bg-[#3a6375] text-white rounded-3xl rounded-tl-none pt-8 pb-7 px-6 border-2 border-[#1e343e] shadow-xl flex flex-col justify-between min-h-[160px]">
            <div class="absolute -top-[14px] left-[-2px] h-[14px] w-32 bg-[#3a6375] border-t-2 border-x-2 border-[#1e343e] rounded-t-2xl before:absolute before:right-[-14px] before:bottom-[-2px] before:w-4 before:h-4 before:bg-transparent before:rounded-bl-2xl before:border-b-2 before:border-l-2 before:border-[#1e343e]"></div>
            <div class="flex justify-between items-start z-10">
                <p class="text-xs font-bold text-teal-100/70 uppercase tracking-widest">Total Karyawan</p>
                <div class="flex -space-x-2">
                    <div class="w-7 h-7 rounded-full bg-[#E7FC93] border-2 border-[#3a6375] flex items-center justify-center text-[10px] text-slate-800 font-bold">A</div>
                    <div class="w-7 h-7 rounded-full bg-[#FFC3F6] border-2 border-[#3a6375] flex items-center justify-center text-[10px] text-slate-800 font-bold">B</div>
                </div>
            </div>
            <div class="z-10">
                <h3 class="text-4xl font-black">{{ $totalKaryawan }}</h3>
                <p class="text-xs text-teal-100/50 mt-1 font-medium">Dari Data Terbaru</p>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="relative bg-white text-slate-800 rounded-3xl rounded-tl-none pt-8 pb-7 px-6 border-2 border-slate-100 shadow-xl flex flex-col justify-between min-h-[160px]">
            <div class="absolute -top-[14px] left-[-2px] h-[14px] w-32 bg-white border-t-2 border-x-2 border-slate-100 rounded-t-2xl before:absolute before:right-[-14px] before:bottom-[-2px] before:w-4 before:h-4 before:bg-transparent before:rounded-bl-2xl before:border-b-2 before:border-l-2 before:border-slate-100"></div>
            <div class="flex justify-between items-center z-10">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Status Overview</p>
                <span class="w-3 h-3 bg-green-400 rounded-full shadow-[0_0_10px_rgba(74,222,128,0.5)]"></span>
            </div>
            <div class="z-10">
                <h3 class="text-4xl font-black text-slate-900">{{ $karyawanDigajiBulanIni }}</h3>
                <p class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg inline-block mt-1">Selesai Digaji</p>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="relative bg-white text-slate-800 rounded-3xl rounded-tl-none pt-8 pb-7 px-6 border-2 border-slate-100 shadow-xl flex flex-col justify-between min-h-[160px]">
            <div class="absolute -top-[14px] left-[-2px] h-[14px] w-32 bg-white border-t-2 border-x-2 border-slate-100 rounded-t-2xl before:absolute before:right-[-14px] before:bottom-[-2px] before:w-4 before:h-4 before:bg-transparent before:rounded-bl-2xl before:border-b-2 before:border-l-2 before:border-slate-100"></div>
            <div class="flex justify-between items-center z-10">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Financial</p>
                <span class="text-[10px] font-black text-amber-500 bg-amber-50 px-2 py-1 rounded-md">IDR</span>
            </div>
            <div class="z-10">
                <h3 class="text-2xl font-black text-slate-900">Rp {{ number_format($totalGajiBulanIni, 0, ',', '.') }}</h3>
                <p class="text-xs text-slate-400 mt-1 font-medium">Pengeluaran Kas</p>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="relative bg-white text-slate-800 rounded-3xl rounded-tl-none pt-8 pb-7 px-6 border-2 border-slate-100 shadow-xl flex flex-col justify-between min-h-[160px]">
            <div class="absolute -top-[14px] left-[-2px] h-[14px] w-32 bg-white border-t-2 border-x-2 border-slate-100 rounded-t-2xl before:absolute before:right-[-14px] before:bottom-[-2px] before:w-4 before:h-4 before:bg-transparent before:rounded-bl-2xl before:border-b-2 before:border-l-2 before:border-slate-100"></div>
            <div class="flex justify-between items-center z-10">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Timeline</p>
                <i class="fa-solid fa-calendar-check text-purple-400"></i>
            </div>
            <div class="z-10">
                <h3 class="text-2xl font-black text-slate-900">{{ Carbon\Carbon::now()->translatedFormat('M Y') }}</h3>
                <p class="text-xs text-slate-400 mt-1 font-medium">Periode Aktif</p>
            </div>
        </div>
    </div>



    {{-- BARIS 3: TABLE & Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- Table --}}
        <div class="lg:col-span-2 bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-50">
            <h4 class="font-bold text-slate-800 mb-6">Daftar Penggajian Terbaru</h4>
            <table class="w-full">
                <thead class="text-[10px] uppercase text-slate-400 font-bold">
                    <tr class="text-left border-b border-slate-50">
                        <th class="pb-4">Nama Karyawan</th>
                        <th class="pb-4">Total Gaji</th>
                        <th class="pb-4">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-bold text-slate-700">
                    @foreach($recentSalaries as $rs)
                    <tr class="border-b border-slate-50 last:border-0">
                        <td class="py-5 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px]">{{ substr($rs->employee->name, 0, 1) }}</div>
                            {{ $rs->employee->name }}
                        </td>
                        <td>Rp {{ number_format($rs->gaji_bersih, 0, ',', '.') }}</td>
                        <td><span class="px-3 py-1 bg-green-50 text-green-500 rounded-full text-[10px]">Paid</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Radial Chart --}}
        <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-50 flex flex-col items-center justify-center">
            <h4 class="font-bold text-slate-800 mb-8 self-start">Completion Rate</h4>
            <div class="relative w-48 h-48 flex items-center justify-center">
                <canvas id="radialChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-4xl font-black text-slate-800">{{ $completionRate }}%</span>
                </div>
            </div>
            <div class="w-full mt-8 space-y-2 text-[10px] font-bold text-slate-500">
                <div class="flex justify-between items-center">
                    <span>Selesai</span> <span class="w-2 h-2 rounded-full bg-[#3895FF]"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Proses</span> <span class="w-2 h-2 rounded-full bg-[#FFC3F6]"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Radial Chart (Satu-satunya grafik yang tersisa)
    const radialCtx = document.getElementById('radialChart').getContext('2d');
    new Chart(radialCtx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [{{ $completionRate }}, {{ 100 - $completionRate }}],
                backgroundColor: ['#3895FF', '#f1f5f9'],
                borderWidth: 0,
                cutout: '80%',
                circumference: 360,
                rotation: 0
            }]
        }
    });
</script>
@endsection