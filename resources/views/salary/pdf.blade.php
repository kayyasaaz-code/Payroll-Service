<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8"/>
   <title>Slip Gaji Resmi - Upahin</title>
   <style>
       /* ── SAMAKAN UKURAN HALAMAN KERTAS (A4 MURNI) ── */
       @page {
           size: A4;
           margin: 0;
       }

       * { margin: 0; padding: 0; box-sizing: border-box; }

       body {
           font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
           color: #1f2937; 
           position: relative;
           width: 210mm;
           height: 297mm;
           background-color: #e2e8f0; /* Background Abu-abu Slate Muda sesuai gambar */
           overflow: hidden;
       }

       /* ── DEKORASI BACKGROUND SESUAI CONTOH GAMBAR ── */
       
       /* Block Warna Oranye di Bagian Atas */
       .bg-top-orange {
           position: absolute;
           top: 0;
           left: 0;
           width: 100%;
           height: 75mm; 
           background-color: #f3b167; /* Oranye pastel */
           z-index: 1;
       }

       /* Elemen Grid/Kotak-kotak di Kiri Bawah */
       .bg-grid-pattern {
           position: absolute;
           bottom: -10mm;
           left: -10mm;
           width: 60mm;
           height: 70mm;
           background-image: 
               linear-gradient(to right, rgba(255, 255, 255, 0.5) 1px, transparent 1px),
               linear-gradient(to top, rgba(255, 255, 255, 0.5) 1px, transparent 1px);
           background-size: 15px 15px;
           transform: rotate(15deg);
           z-index: 1;
       }

       /* Elemen Garis Kuning Dekoratif di Sisi Kiri & Kanan */
       .bg-lines-left {
           position: absolute;
           bottom: 100mm;
           left: 0;
           width: 25mm;
           height: 10mm;
           border-top: 3px solid #f3b167;
           border-bottom: 3px solid #f3b167;
           opacity: 0.7;
           z-index: 1;
       }
       .bg-lines-right {
           position: absolute;
           top: 120mm;
           right: 0;
           width: 20mm;
           height: 8mm;
           border-top: 3px solid #f3b167;
           border-bottom: 3px solid #f3b167;
           opacity: 0.7;
           z-index: 1;
       }

       /* Elemen Garis Putus-putus Lengkung (Dashed Wave) */
       .bg-wave-1 {
           position: absolute;
           top: 110mm;
           left: -20mm;
           width: 50mm;
           height: 50mm;
           border: 2px dashed rgba(255, 255, 255, 0.6);
           border-radius: 50%;
           z-index: 1;
       }
       .bg-wave-2 {
           position: absolute;
           top: 80mm;
           right: -15mm;
           width: 60mm;
           height: 60mm;
           border: 2px dashed rgba(255, 255, 255, 0.6);
           border-radius: 50%;
           z-index: 1;
       }

       /* Elemen Starburst/Bintang Lancip Gelap di Kanan */
       .bg-starburst {
           position: absolute;
           bottom: 110mm;
           right: -15mm;
           width: 40mm;
           height: 40mm;
           background: radial-gradient(circle, #1e293b 10%, transparent 11%);
           background-size: 8px 8px;
           opacity: 0.15;
           z-index: 1;
       }

       /* Ornamen Stempel Bulat "Journey" di Kanan Bawah */
       .bg-stamp {
           position: absolute;
           bottom: 25mm;
           right: 25mm;
           width: 45mm;
           height: 45mm;
           border: 4px dashed #b91c1c;
           border-radius: 50%;
           opacity: 0.25;
           transform: rotate(-15deg);
           z-index: 1;
           display: flex;
           align-items: center;
           justify-content: center;
           color: #b91c1c;
           font-weight: 900;
           font-size: 14px;
           letter-spacing: 2px;
       }

       /* Container Pemegang Posisi Struk */
       .page-container {
           position: absolute;
           top: 0;
           left: 0;
           width: 100%;
           height: 100%;
           z-index: 2; 
           display: block;
           padding-top: 30mm;
       }

       /* ── LAYOUT STRUK KASIR (DENGAN EFEK GUNTINGAN GERGAJI) ── */
       .receipt-card {
           width: 110mm; /* Diperlebar sedikit agar terlihat gagah dan pas di A4 */
           margin: 0 auto; 
           background: #ffffff;
           position: relative;
           box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
           padding: 40px 30px;
           
           /* Memberikan ruang kosong di atas dan bawah untuk efek gerigi agar tidak terpotong */
           margin-top: 12px;
           margin-bottom: 12px;
       }

       /* Efek Gigi Gergaji Sempurna Menggunakan Linear Gradient Segitiga */
       .receipt-card::before,
       .receipt-card::after {
           content: "";
           position: absolute;
           left: 0;
           width: 100%;
           height: 12px;
           background-repeat: repeat-x;
           background-size: 12px 12px;
       }

       /* Gerigi Ujung Atas */
       .receipt-card::before {
           top: -12px;
           background-image: linear-gradient(135deg, #ffffff 4px, transparent 0), 
                             linear-gradient(225deg, #ffffff 4px, transparent 0);
       }

       /* Gerigi Ujung Bawah */
       .receipt-card::after {
           bottom: -12px;
           background-image: linear-gradient(45deg, #ffffff 4px, transparent 0), 
                             linear-gradient(135deg, transparent 4px, #ffffff 0);
       }

       /* Setengah Lingkaran Sobekan Karcis di Sisi Kiri & Kanan */
       .ticket-notch-left, .ticket-notch-right {
           position: absolute;
           top: 65%;
           width: 16px;
           height: 26px;
           background-color: #e2e8f0; /* Menyamakan warna background luar */
           z-index: 3;
       }
       .ticket-notch-left {
           left: 0;
           border-radius: 0 20px 20px 0;
           border: 1px solid rgba(0,0,0,0.05);
           border-left: none;
       }
       .ticket-notch-right {
           right: 0;
           border-radius: 20px 0 0 20px;
           border: 1px solid rgba(0,0,0,0.05);
           border-right: none;
       }

       /* ── Bagian Konten Dalam Struk ── */
       .brand-header {
           text-align: center;
           margin-bottom: 16px;
       }

       .logo-container {
           display: inline-flex;
           align-items: center;
           justify-content: center;
           gap: 2px; 
           margin-bottom: 12px;
       }

       .logo-u-img {
           height: 28px; 
           width: auto;
           display: block;
           vertical-align: middle;
       }

       .brand-pill {
           background-color: #FFD900; 
           padding: 4px 16px;
           border-radius: 20px; 
           display: inline-block;
       }

       .brand-pill h1 {
           font-size: 18px;
           font-weight: 800;
           color: #000051;
           line-height: 1;
           letter-spacing: -0.3px;
       }
       
       .receipt-title {
           font-size: 13px;
           font-weight: 800;
           color: #16a34a;
           margin-top: 4px;
           letter-spacing: 0.5px;
       }

       .divider {
           border-top: 2px dashed #cbd5e1;
           margin: 14px 0;
           width: 100%;
       }

       .info-row {
           margin: 6px 0;
           display: flex;
           justify-content: space-between;
           font-size: 12px;
       }
       .info-label { color: #6b7280; }
       .info-value { font-weight: 600; text-align: right; color: #111827; }

       .section-title {
           font-size: 11px;
           font-weight: 700;
           text-transform: uppercase;
           margin-top: 16px;
           margin-bottom: 6px;
           color: #6b7280;
           letter-spacing: 0.05em;
       }
       
       .salary-table {
           width: 100%;
           border-collapse: collapse;
       }
       .salary-table td {
           padding: 6px 0;
           font-size: 12px;
           color: #1f2937;
       }
       .salary-table td.amount {
           text-align: right;
           font-weight: 600;
       }
       .text-green { color: #16a34a; }
       .text-red   { color: #dc2626; }

       .total-box {
           background: #f8fafc;
           border-radius: 8px;
           padding: 14px;
           text-align: center;
           margin: 18px 0;
           border: 1px solid #e2e8f0;
       }
       .total-label {
           font-size: 11px;
           color: #1f2937;
           font-weight: bold;
       }
       .total-amount {
           font-size: 22px;
           font-weight: 800;
           color: #1d4ed8;
           margin: 4px 0;
       }

       .footer-area {
           text-align: center;
           margin-top: 15px;
       }
       .qr-code {
           width: 55px;
           height: 55px;
           border: 1.5px solid #e5e7eb;
           margin: 10px auto;
           line-height: 51px;
           font-size: 9px;
           font-weight: bold;
           color: #9ca3af;
           background: #ffffff;
           border-radius: 6px;
           letter-spacing: 1px;
       }
       .sys-note {
           font-size: 9px;
           color: #9ca3af;
           line-height: 1.4;
       }
   </style>
</head>
<body>

<div class="bg-top-orange"></div>
<div class="bg-grid-pattern"></div>
<div class="bg-lines-left"></div>
<div class="bg-lines-right"></div>
<div class="bg-wave-1"></div>
<div class="bg-wave-2"></div>
<div class="bg-starburst"></div>
<div class="bg-stamp">JOURNEY</div>

<div class="page-container">

   <div class="receipt-card">
      <div class="ticket-notch-left"></div>
      <div class="ticket-notch-right"></div>

      <div class="brand-header">
          <div class="logo-container">
              <img src="{{ public_path('asset/logo u.png') }}" alt="U" class="logo-u-img">           
              <div class="brand-pill">
                  <h1>Pahin</h1>
              </div>
          </div>
          
          <div style="font-size: 12px; color: #475569; font-weight: bold; letter-spacing: 0.3px;">PT. Adalah Pokoknya</div>
          <div class="receipt-title">TRANSAKSI GAJI BERHASIL</div>
      </div>

      <div class="divider"></div>

      <div class="info-row">
          <span class="info-label">Nama Karyawan</span>
          <span class="info-value">{{ $salary->employee->name }}</span>
      </div>
      <div class="info-row">
          <span class="info-label">NIP</span>
          <span class="info-value">{{ $salary->employee->nip }}</span>
      </div>
      <div class="info-row">
          <span class="info-label">Jabatan</span>
          <span class="info-value">{{ $salary->employee->position ?? '-' }}</span>
      </div>
      <div class="info-row">
          <span class="info-label">Departemen</span>
          <span class="info-value">{{ $salary->employee->department ?? '-' }}</span>
      </div>
      <div class="info-row">
          <span class="info-label">Periode</span>
          <span class="info-value">
              @php
                  $namaBulan = [
                      1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                      5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                      9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                  ];
              @endphp
              {{ $namaBulan[$salary->bulan] }} {{ $salary->tahun }}
          </span>
      </div>

      <div class="divider"></div>

      <div class="section-title">Pendapatan</div>
      <table class="salary-table">
          <tr>
              <td>Gaji Pokok</td>
              <td class="amount">Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
          </tr>
          <tr>
              <td>Tunjangan Makan</td>
              <td class="amount text-green">+ Rp {{ number_format($salary->tunjangan_makan, 0, ',', '.') }}</td>
          </tr>
          <tr>
              <td>Tunjangan Transportasi</td>
              <td class="amount text-green">+ Rp {{ number_format($salary->tunjangan_transportasi, 0, ',', '.') }}</td>
          </tr>
      </table>

      <div class="section-title">Potongan</div>
      <table class="salary-table">
          <tr>
              <td>Potongan</td>
              <td class="amount text-red">- Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
          </tr>
      </table>

      <div class="divider"></div>

      <div class="total-box">
          <div class="total-label">Gaji Bersih Diterima</div>
          <div class="total-amount">Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}</div>
          <div style="font-size: 9px; font-weight: 700; color: #16a34a; margin-top: 4px; letter-spacing: 0.3px;">✓ TERVERIFIKASI SISTEM</div>
      </div>

      <div class="divider"></div>

      <div class="footer-area">
          <div style="font-size: 11px; font-weight: bold; color: #475569;">Hormat kami, HRD / Manager</div>
          <div style="font-size: 10px; color: #9ca3af; margin-top: 2px;">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
          
          <div class="qr-code">UPAHIN</div>
          
          <div class="sys-note">
              Dokumen ini digenerate otomatis oleh sistem payroll.<br>
              Tidak memerlukan tanda tangan basah.<br>
              <span style="font-family: monospace; font-size: 8px;">Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span>
          </div>
      </div>

   </div>

</div>

</body>
</html>