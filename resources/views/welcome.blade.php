<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portal Payroll Baru Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: "Plus Jakarta Sans", sans-serif;
      }
    </style>
  </head>
  <body
    class="bg-white min-h-screen w-screen flex flex-col justify-between p-6 md:p-10 lg:p-14 overflow-x-hidden gap-12"
  >
    
    @if (Route::has('login'))
      <header class="w-full max-w-7xl mx-auto flex justify-end not-has-[nav]:hidden">
          <nav class="flex items-center gap-3">
              @auth
                  <a
                      href="{{ url('/dashboard') }}"
                      class="inline-block px-5 py-2 bg-white text-black font-bold border-2 border-black rounded-xl text-sm transition-transform hover:-translate-y-0.5 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"
                  >
                      Dashboard
                  </a>
              @else
                  <a
                      href="{{ route('login') }}"
                      class="inline-block px-5 py-2 text-gray-700 font-bold hover:text-black text-sm"
                  >
                      Log in
                  </a>

                  @if (Route::has('register'))
                      <a
                          href="{{ route('register') }}"
                          class="inline-block px-5 py-2 bg-black text-white font-bold border-2 border-black rounded-xl text-sm transition-transform hover:-translate-y-0.5 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]"
                      >
                          Register
                      </a>
                  @endif
              @endauth
          </nav>
      </header>
    @endif

    <main class="w-full max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center my-auto">
      
      <section
        class="lg:col-span-5 flex items-center justify-center min-h-62.5 lg:min-h-87.5"
        aria-label="Ilustrasi Portal"
      >
        <img
          src="{{ asset('asset/kiri.png') }}"
          alt="Kelebihan Portal Payroll: Akurat, Tepat Waktu, Mudah"
          class="w-full object-contain h-auto max-w-[450px] lg:max-w-full"
        />
      </section>

      <section class="lg:col-span-7 space-y-10 lg:pl-6">
        <header class="space-y-4">
          <h1
            class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-950 leading-[1.15]"
          >
            Selamat Datang<br />di
            <span class="text-[#5B3BFF] relative inline-block">
              Portal Payroll
              <span
                class="absolute bottom-2 left-0 w-full h-3 bg-[#6FCF97]/70 -z-10 rounded-full"
              ></span>
            </span>
            <span class="text-[#5B3BFF]">Baru</span> Anda
          </h1>
          <p
            class="text-gray-500 text-lg md:text-xl max-w-xl font-medium leading-relaxed"
          >
            Kelola gaji, unduh slip, dan pantau kehadiran Anda dalam satu
            tempat yang ramah.
          </p>
        </header>

        <div
          class="relative grid grid-cols-1 sm:grid-cols-12 gap-5 pt-4 max-w-2xl"
        >
          <div
            class="absolute -top-6 right-8 bg-[#78F48C] text-xs font-black border-2 border-black px-4 py-1.5 rounded-xl shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] rotate-6 z-20"
          >
            Proses Cepat ✨
          </div>

          <div
            class="sm:col-span-7 bg-white border-2 border-black rounded-2xl p-5 shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] space-y-4 z-10 transform -rotate-1"
          >
            <div
              class="flex items-center justify-between border-b-2 border-dashed border-gray-200 pb-3"
            >
              <span class="text-xs font-extrabold text-gray-900 tracking-wide"
                >Slip Gaji Terakhir</span
              >
              <i data-lucide="file-text" class="w-4 h-4 text-gray-500"></i>
            </div>
            <div class="space-y-2 text-xs text-gray-500 font-semibold">
              <div class="flex justify-between">
                <span>Monthly payment</span
                ><span class="text-gray-900 font-bold">$1,758 / mo.</span>
              </div>
              <div class="flex justify-between">
                <span>Your home</span
                ><span class="text-gray-900 font-bold">$2,360,00</span>
              </div>
              <div class="flex justify-between items-center">
                <span>Interest</span
                ><span
                  class="text-emerald-600 font-extrabold bg-emerald-100/70 px-2 py-0.5 rounded-lg border border-emerald-200"
                  >8.84%</span
                >
              </div>
            </div>
            <div
              class="border-t-2 border-black pt-3 flex justify-between items-center"
            >
              <span class="text-sm font-extrabold text-gray-900">Total</span>
              <span class="text-base font-black text-gray-950"
                >Rp. 159.000</span
              >
            </div>
          </div>

          <div
            class="sm:col-span-5 bg-white border-2 border-black rounded-2xl p-5 shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] space-y-4 self-end transform rotate-2 z-10"
          >
            <h3 class="text-xs font-extrabold text-gray-900 tracking-wide">
              Kehadiran Bulan Ini
            </h3>
            <div class="space-y-3">
              <div class="space-y-1.5">
                <div
                  class="flex items-center gap-1.5 text-[11px] text-emerald-600 font-extrabold"
                >
                  <i
                    data-lucide="check-circle-2"
                    class="w-3.5 h-3.5 stroke-[2.5]"
                  ></i>
                  Kehadiran / 3
                </div>
                <div
                  class="w-full bg-gray-100 h-2.5 rounded-full border border-black overflow-hidden"
                >
                  <div class="bg-[#6FCF97] h-full w-[80%] rounded-full"></div>
                </div>
              </div>
              <div
                class="flex items-center gap-1.5 text-[11px] text-gray-400 font-semibold"
              >
                <i data-lucide="clock" class="w-3.5 h-3.5"></i> Attendiran
              </div>
            </div>
          </div>

          <div
            class="absolute -bottom-6 right-20 opacity-20 grid grid-cols-4 gap-1.5 text-[11px] font-black pointer-events-none hidden sm:grid select-none text-gray-400"
          >
            <div class="border border-gray-300 p-1 rounded">14</div>
            <div class="border border-gray-300 p-1 rounded">15</div>
            <div
              class="border border-black p-1 bg-yellow-400 text-black rounded shadow-[1px_1px_0px_rgba(0,0,0,1)]"
            >
              16
            </div>
            <div class="border border-gray-300 p-1 rounded">17</div>
          </div>
        </div>
      </section>
    </main>

    <footer class="w-full space-y-6 max-w-7xl mx-auto">
      <form
        action="{{ route('login') }}"
        method="POST"
        class="bg-white text-black p-2 rounded-2xl md:rounded-full border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] flex flex-col md:flex-row items-center gap-2 max-w-4xl mx-auto w-full transition-transform focus-within:translate-y-0.5"
        aria-label="Form Masuk"
      >
        @csrf
        <div
          class="flex flex-col sm:flex-row w-full divide-y sm:divide-y-0 sm:divide-x divide-gray-800 px-4 py-2 gap-3 sm:gap-4"
        >
          <div class="w-full py-1">
            <label for="email" class="sr-only">Email Perusahaan</label>
            <input
              type="email"
              name="email"
              id="email"
              required
              placeholder="Masukkan Email Perusahaan Anda"
              class="bg-transparent text-sm w-full focus:outline-none placeholder-gray-500 text-white font-medium"
            />
          </div>
          <div class="w-full py-1 sm:pl-4">
            <label for="password" class="sr-only">Kata Sandi</label>
            <input
              type="password"
              name="password"
              id="password"
              required
              placeholder="Kata Sandi"
              class="bg-transparent text-sm w-full focus:outline-none placeholder-gray-500 text-white font-medium"
            />
          </div>
        </div>
        <button
          type="submit"
          class="w-full md:w-auto bg-black text-white hover:text-black hover:bg-white  hover:border-black font-extrabold px-8 py-3.5 rounded-xl md:rounded-full flex items-center justify-center gap-2 transition-all whitespace-nowrap group border-2 border-black md:border-none shadow-[3px_3px_0px_rgba(255,255,255,0.2)] md:shadow-none"
        >
          Masuk Sekarang
          <i
            data-lucide="arrow-right"
            class="w-4 h-4 transition-transform group-hover:translate-x-1 stroke-[2.5]"
          ></i>
        </button>
      </form>

    </footer>

    <script>
      lucide.createIcons();
    </script>
  </body>
</html>