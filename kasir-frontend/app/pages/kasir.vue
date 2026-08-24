<template>
  <div class="relative min-h-screen bg-[#ECE5DA] font-['Nunito_Sans']">
    <div class="pattern-overlay" />
    <div class="corner-blob corner-blob-a" />
    <div class="corner-blob corner-blob-b" />

    <!-- HEADER -->
    <header
      class="sticky top-0 z-10 border-b border-[#E4DDD1] bg-[#FFFDF9]/85 backdrop-blur"
    >
      <div
        class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
      >
        <div class="flex items-center gap-2">
          <img
            src="/logo-uniqlo.png"
            alt="UNIQLO"
            class="h-8 w-8 rounded-lg object-cover shadow-sm"
          />

          <h1
            class="font-['Fraunces'] text-[15px] font-semibold tracking-tight text-[#2B2126]"
          >
            Kasir · Uniqlo
          </h1>
        </div>

        <nav class="flex items-center gap-1">
          <NuxtLink
            to="/kasir"
            class="rounded-md bg-[#55284A] px-3 py-1.5 text-sm font-medium text-white"
          >
            Kasir
          </NuxtLink>

          <NuxtLink
            to="/barang"
            class="rounded-md px-3 py-1.5 text-sm font-medium text-[#8A7A6D] transition-colors hover:bg-[#F4EFE5] hover:text-[#2B2126]"
          >
            Kelola Barang
          </NuxtLink>

          <NuxtLink
            to="/riwayat"
            class="rounded-md px-3 py-1.5 text-sm font-medium text-[#8A7A6D] transition-colors hover:bg-[#F4EFE5] hover:text-[#2B2126]"
          >
            Riwayat
          </NuxtLink>

          <button
            @click="logout"
            class="ml-2 rounded-md px-3 py-1.5 text-sm font-medium text-[#8A7A6D] transition-colors hover:bg-red-50 hover:text-red-600"
          >
            Keluar
          </button>
        </nav>
      </div>
    </header>

    <!-- MAIN -->
    <main class="relative z-[1] mx-auto max-w-6xl px-6 py-10">
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- ========================= -->
        <!-- DAFTAR BARANG -->
        <!-- ========================= -->
        <div class="lg:col-span-2">
          <div class="mb-4 flex items-center justify-between">
            <h2
              class="font-['Fraunces'] text-lg font-semibold tracking-tight text-[#2B2126]"
            >
              Pilih Barang
            </h2>

            <p class="text-sm text-[#A69A8C]">
              {{ barangTerfilter.length }} produk
            </p>
          </div>

          <!-- SEARCH -->
          <div class="relative mb-4">
            <svg
              class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A69A8C]"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>

            <input
              v-model="search"
              type="text"
              placeholder="Cari nama atau kode barang..."
              class="w-full rounded-lg border border-[#E4DDD1] bg-[#FFFDF9] py-2 pl-9 pr-3 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
            />
          </div>

          <!-- EMPTY -->
          <div
            v-if="daftarBarang.length === 0"
            class="rounded-xl border border-dashed border-[#DCD3C4] bg-[#FFFDF9] py-16 text-center text-sm text-[#A69A8C]"
          >
            Belum ada barang tersedia.
          </div>

          <!-- SEARCH EMPTY -->
          <div
            v-else-if="barangTerfilter.length === 0"
            class="rounded-xl border border-dashed border-[#DCD3C4] bg-[#FFFDF9] py-16 text-center text-sm text-[#A69A8C]"
          >
            Barang "{{ search }}" tidak ditemukan.
          </div>

          <!-- PRODUCT LIST -->
          <div v-else class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <button
              v-for="b in barangTerfilter"
              :key="b.id"
              type="button"
              @click="tambahKeKeranjang(b)"
              :disabled="b.stok === 0"
              class="group relative flex flex-col items-start overflow-hidden rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-4 text-left shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:border-[#E1D26A] hover:shadow-md active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:translate-y-0 disabled:hover:shadow-sm"
            >
              <span
                class="pointer-events-none absolute inset-0 scale-0 rounded-xl bg-[#55284A]/10 transition-transform duration-300 group-active:scale-100"
              />

              <div class="line-clamp-2 text-sm font-semibold text-[#2B2126]">
                {{ b.nama_barang }}
              </div>

              <div class="mt-1.5 text-sm font-medium text-[#C24C3F]">
                Rp {{ formatRupiah(b.harga) }}
              </div>

              <div class="mt-2 text-xs text-[#A69A8C]">
                {{ b.stok === 0 ? "Stok habis" : `Stok: ${b.stok}` }}
              </div>

              <span
                class="absolute right-3 top-3 flex h-6 w-6 scale-0 items-center justify-center rounded-full bg-[#55284A] text-white opacity-0 transition-all duration-150 group-hover:scale-100 group-hover:opacity-100"
              >
                +
              </span>
            </button>
          </div>
        </div>

        <!-- ========================= -->
        <!-- KERANJANG -->
        <!-- ========================= -->
        <div class="lg:col-span-1">
          <div
            class="sticky top-24 rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-5 shadow-sm"
          >
            <!-- CART HEADER -->
            <div class="mb-4 flex items-center justify-between">
              <h2
                class="font-['Fraunces'] text-lg font-semibold tracking-tight text-[#2B2126]"
              >
                Keranjang
              </h2>

              <span
                v-if="keranjang.length > 0"
                :key="jumlahItem"
                class="flex h-6 min-w-6 items-center justify-center rounded-full bg-[#55284A] px-1.5 text-xs font-bold text-white animate-bounce-once"
              >
                {{ jumlahItem }}
              </span>
            </div>

            <!-- CART EMPTY -->
            <div
              v-if="keranjang.length === 0"
              class="py-10 text-center text-sm text-[#A69A8C]"
            >
              Keranjang masih kosong.<br />
              Klik barang untuk menambahkan.
            </div>

            <!-- CART ITEMS -->
            <TransitionGroup
              v-else
              tag="div"
              class="max-h-52 space-y-3 overflow-y-auto pr-1"
              enter-active-class="transition duration-200 ease-out"
              enter-from-class="opacity-0 -translate-y-1"
              leave-active-class="transition duration-150 ease-in"
              leave-to-class="opacity-0 translate-x-2"
            >
              <div
                v-for="item in keranjang"
                :key="item.id"
                class="flex items-center justify-between gap-2"
              >
                <div class="min-w-0 flex-1">
                  <div class="truncate text-sm font-medium text-[#2B2126]">
                    {{ item.nama_barang }}
                  </div>

                  <div class="text-xs text-[#A69A8C]">
                    Rp {{ formatRupiah(item.harga) }}
                  </div>
                </div>

                <!-- QTY -->
                <div class="flex items-center gap-1.5">
                  <button
                    type="button"
                    @click="kurangiQty(item)"
                    class="flex h-6 w-6 items-center justify-center rounded-md border border-[#E4DDD1] text-[#8A7A6D] transition-colors hover:border-[#E1D26A] hover:bg-[#F4EFE5] hover:text-[#55284A] active:scale-90"
                  >
                    −
                  </button>

                  <span
                    class="w-5 text-center text-sm font-medium text-[#2B2126]"
                  >
                    {{ item.qty }}
                  </span>

                  <button
                    type="button"
                    @click="tambahKeKeranjang(item)"
                    :disabled="item.qty >= item.stok"
                    class="flex h-6 w-6 items-center justify-center rounded-md border border-[#E4DDD1] text-[#8A7A6D] transition-colors hover:border-[#E1D26A] hover:bg-[#F4EFE5] hover:text-[#55284A] active:scale-90 disabled:cursor-not-allowed disabled:opacity-40"
                  >
                    +
                  </button>
                </div>

                <!-- ITEM TOTAL -->
                <div
                  class="w-20 shrink-0 text-right text-sm font-semibold text-[#2B2126]"
                >
                  Rp {{ formatRupiah(item.harga * item.qty) }}
                </div>
              </div>
            </TransitionGroup>

            <!-- ========================= -->
            <!-- VOUCHER -->
            <!-- ========================= -->
            <div class="mt-4 border-t border-[#F0E9DC] pt-4">
              <label class="mb-1 block text-xs font-medium text-[#8A7A6D]">
                Voucher Diskon
              </label>

              <!-- INPUT VOUCHER -->
              <div v-if="!voucherAktif" class="flex gap-2">
                <input
                  v-model="kodeVoucherInput"
                  @keyup.enter="terapkanVoucher"
                  type="text"
                  placeholder="Masukkan kode..."
                  autocomplete="off"
                  class="w-full rounded-lg border border-[#E4DDD1] px-3 py-1.5 text-sm uppercase text-[#2B2126] placeholder:normal-case placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
                />

                <button
                  type="button"
                  @click="terapkanVoucher"
                  :disabled="!kodeVoucherInput || keranjang.length === 0"
                  class="rounded-lg bg-[#55284A] px-3 py-1.5 text-xs font-semibold text-white transition-all hover:bg-[#452140] disabled:cursor-not-allowed disabled:bg-[#E4DDD1]"
                >
                  Pakai
                </button>
              </div>

              <!-- VOUCHER AKTIF -->
              <div
                v-else
                class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2"
              >
                <div>
                  <div class="text-xs font-bold text-emerald-700">
                    🎟️ {{ voucherAktif.kode }}
                  </div>

                  <div class="mt-0.5 text-[11px] text-emerald-600">
                    {{ voucherAktif.deskripsi }}
                  </div>
                </div>

                <button
                  type="button"
                  @click="hapusVoucher"
                  class="rounded-md px-2 py-1 font-bold text-emerald-700 transition-colors hover:bg-red-100 hover:text-red-600"
                >
                  ✕
                </button>
              </div>

              <!-- VOUCHER MESSAGE -->
              <p
                v-if="pesanVoucher"
                class="mt-1 text-xs"
                :class="voucherAktif ? 'text-emerald-600' : 'text-red-500'"
              >
                {{ pesanVoucher }}
              </p>

              <!-- VOUCHER INFO -->
              <div
                v-if="!voucherAktif && keranjang.length > 0"
                class="mt-2 rounded-lg bg-[#F8F4EC] p-2.5"
              >
                <p class="text-[11px] font-semibold text-[#8A7A6D]">
                  Voucher tersedia:
                </p>

                <p class="mt-1 text-[10px] leading-relaxed text-[#A69A8C]">
                  TAQIYGANTENG = Diskon 10%<br />
                  TAQIYSHOLEH = Potongan Rp 80.000<br />
                  TAQIYBAIK = Diskon 50%
                </p>
              </div>
            </div>

            <!-- ========================= -->
            <!-- TOTAL -->
            <!-- ========================= -->
            <div
              class="mt-3 space-y-1.5 border-t border-[#F0E9DC] pt-3 text-sm"
            >
              <div class="flex justify-between text-[#8A7A6D]">
                <span>Subtotal</span>
                <span> Rp {{ formatRupiah(subtotal) }} </span>
              </div>

              <div
                v-if="nominalDiskon > 0"
                class="flex justify-between font-medium text-emerald-600"
              >
                <span>Diskon</span>

                <span> - Rp {{ formatRupiah(nominalDiskon) }} </span>
              </div>

              <div
                class="flex items-center justify-between text-base font-semibold text-[#2B2126]"
              >
                <span>Total Akhir</span>

                <span> Rp {{ formatRupiah(totalAkhir) }} </span>
              </div>
            </div>

            <!-- ========================= -->
            <!-- PAYMENT -->
            <!-- ========================= -->
            <div class="mt-4">
              <label class="mb-1.5 block text-xs font-medium text-[#8A7A6D]">
                Metode Pembayaran
              </label>

              <div class="grid grid-cols-3 gap-1.5">
                <button
                  type="button"
                  @click="ubahMetodePembayaran('tunai')"
                  :class="
                    metodePembayaran === 'tunai'
                      ? 'bg-[#55284A] text-white'
                      : 'bg-[#F4EFE5] text-[#2B2126] hover:bg-[#E4DDD1]'
                  "
                  class="rounded-lg py-1.5 text-xs font-semibold transition-all"
                >
                  💵 Tunai
                </button>

                <button
                  type="button"
                  @click="ubahMetodePembayaran('qris')"
                  :class="
                    metodePembayaran === 'qris'
                      ? 'bg-[#55284A] text-white'
                      : 'bg-[#F4EFE5] text-[#2B2126] hover:bg-[#E4DDD1]'
                  "
                  class="rounded-lg py-1.5 text-xs font-semibold transition-all"
                >
                  📱 QRIS
                </button>

                <button
                  type="button"
                  @click="ubahMetodePembayaran('debit')"
                  :class="
                    metodePembayaran === 'debit'
                      ? 'bg-[#55284A] text-white'
                      : 'bg-[#F4EFE5] text-[#2B2126] hover:bg-[#E4DDD1]'
                  "
                  class="rounded-lg py-1.5 text-xs font-semibold transition-all"
                >
                  💳 Debit
                </button>
              </div>
            </div>

            <!-- ========================= -->
            <!-- CASH -->
            <!-- ========================= -->
            <div v-if="metodePembayaran === 'tunai'" class="mt-3">
              <label class="mb-1 block text-xs font-medium text-[#8A7A6D]">
                Uang Tunai
              </label>

              <input
                :value="formatInputBayar"
                @input="onBayarInput($event.target.value)"
                type="text"
                inputmode="numeric"
                placeholder="0"
                class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
              />

              <div
                v-if="bayar > 0"
                class="mt-2 flex items-center justify-between text-sm"
              >
                <span class="text-[#8A7A6D]">
                  {{ kembalian >= 0 ? "Kembalian" : "Uang Kurang" }}
                </span>

                <span
                  :class="
                    kembalian >= 0
                      ? 'font-medium text-emerald-600'
                      : 'font-medium text-red-500'
                  "
                >
                  Rp {{ formatRupiah(Math.abs(kembalian)) }}
                </span>
              </div>
            </div>

            <!-- ========================= -->
            <!-- QRIS -->
            <!-- ========================= -->
            <div
              v-else-if="metodePembayaran === 'qris'"
              class="mt-3 rounded-lg border border-[#E4DDD1] bg-[#FFFDF9] p-4 text-center"
            >
              <p class="mb-2 text-xs font-medium text-[#8A7A6D]">
                Scan QRIS di bawah ini:
              </p>

              <img
                :src="qrisUrl"
                alt="QRIS Code"
                class="mx-auto h-32 w-32 rounded-md border bg-white p-1 shadow-sm"
              />

              <p class="mt-2 text-xs font-bold text-[#2B2126]">
                Total Tagihan: Rp {{ formatRupiah(totalAkhir) }}
              </p>

              <p class="mt-1 text-[10px] text-[#A69A8C]">
                Simulasi pembayaran QRIS
              </p>
            </div>

            <!-- ========================= -->
            <!-- DEBIT -->
            <!-- ========================= -->
            <div
              v-else-if="metodePembayaran === 'debit'"
              class="mt-3 rounded-lg border border-[#E4DDD1] bg-[#FFFDF9] p-4 text-center"
            >
              <div class="text-3xl">💳</div>

              <p class="mt-2 text-xs text-[#8A7A6D]">
                Silakan geser / masukkan kartu pada Mesin EDC.
              </p>

              <p class="mt-2 text-xs font-bold text-[#2B2126]">
                Total Tagihan: Rp {{ formatRupiah(totalAkhir) }}
              </p>

              <p class="mt-1 text-[10px] text-[#A69A8C]">
                Simulasi pembayaran debit
              </p>
            </div>

            <!-- ========================= -->
            <!-- BUTTON -->
            <!-- ========================= -->
            <div class="mt-4 flex gap-2">
              <button
                type="button"
                @click="batalkanTransaksi"
                :disabled="keranjang.length === 0 || memproses"
                class="w-full rounded-lg border border-[#E4DDD1] py-2.5 text-sm font-semibold text-[#8A7A6D] transition-all hover:bg-[#F4EFE5] active:scale-95 disabled:cursor-not-allowed disabled:opacity-40"
              >
                Batalkan
              </button>

              <button
                type="button"
                @click="prosesTransaksi"
                :disabled="!bisaBayar"
                class="w-full rounded-lg bg-[#55284A] py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#452140] active:scale-95 disabled:cursor-not-allowed disabled:bg-[#E4DDD1] disabled:text-[#A69A8C]"
              >
                {{ memproses ? "Memproses..." : "Bayar Selesai" }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- ========================= -->
    <!-- STRUK -->
    <!-- ========================= -->
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-100 ease-in"
      leave-to-class="opacity-0"
    >
      <div
        v-if="struk"
        id="struk-print-wrapper"
        class="fixed inset-0 z-20 flex items-center justify-center bg-[#2B2126]/45 px-4 print:static print:bg-transparent print:px-0"
      >
        <div
          id="struk-area"
          class="w-full max-w-xs rounded-xl bg-[#FFFDF9] p-6 shadow-lg print:rounded-none print:shadow-none"
        >
          <!-- STRUK HEADER -->
          <div class="text-center">
            <p class="font-['Fraunces'] text-sm font-bold text-[#2B2126]">
              Uniqlo by TaqiyCurut
            </p>

            <p class="mt-0.5 text-xs text-[#A69A8C]">
              {{ struk.no_nota }}
            </p>

            <p class="text-xs text-[#A69A8C]">
              {{ formatTanggal(struk.tanggal) }}
            </p>
          </div>

          <div class="my-3 border-t border-dashed border-[#DCD3C4]" />

          <!-- ITEMS -->
          <div class="space-y-1.5">
            <div v-for="item in struk.items" :key="item.id" class="text-xs">
              <div class="flex justify-between font-medium text-[#2B2126]">
                <span class="truncate pr-2">
                  {{ item.nama_barang }}
                </span>

                <span class="shrink-0">
                  Rp {{ formatRupiah(item.harga * item.qty) }}
                </span>
              </div>

              <div class="text-[#A69A8C]">
                {{ item.qty }} x Rp {{ formatRupiah(item.harga) }}
              </div>
            </div>
          </div>

          <div class="my-3 border-t border-dashed border-[#DCD3C4]" />

          <!-- TOTAL STRUK -->
          <div class="space-y-1 text-xs">
            <div class="flex justify-between text-[#8A7A6D]">
              <span>Metode Bayar</span>

              <span class="font-medium uppercase text-[#2B2126]">
                {{ struk.metode }}
              </span>
            </div>

            <div class="flex justify-between text-[#8A7A6D]">
              <span>Subtotal</span>

              <span> Rp {{ formatRupiah(struk.subtotal) }} </span>
            </div>

            <div
              v-if="struk.diskon > 0"
              class="flex justify-between text-emerald-600"
            >
              <span>
                Diskon
                <span v-if="struk.kodeVoucher">
                  ({{ struk.kodeVoucher }})
                </span>
              </span>

              <span> - Rp {{ formatRupiah(struk.diskon) }} </span>
            </div>

            <div class="flex justify-between font-semibold text-[#2B2126]">
              <span>Total Akhir</span>

              <span> Rp {{ formatRupiah(struk.total) }} </span>
            </div>

            <div class="flex justify-between text-[#8A7A6D]">
              <span>Bayar</span>

              <span> Rp {{ formatRupiah(struk.bayar) }} </span>
            </div>

            <div
              v-if="struk.metode === 'tunai'"
              class="flex justify-between text-[#8A7A6D]"
            >
              <span>Kembali</span>

              <span> Rp {{ formatRupiah(struk.kembali) }} </span>
            </div>
          </div>

          <div class="my-3 border-t border-dashed border-[#DCD3C4]" />

          <p class="text-center text-xs text-[#A69A8C]">
            Terima kasih telah berbelanja
          </p>

          <!-- STRUK BUTTON -->
          <div class="mt-5 flex gap-2 print:hidden">
            <button
              type="button"
              @click="tutupStruk"
              class="w-full rounded-lg border border-[#E4DDD1] py-2 text-sm font-medium text-[#8A7A6D] transition-all hover:bg-[#F4EFE5] active:scale-95"
            >
              Tutup
            </button>

            <button
              type="button"
              @click="cetakStruk"
              class="w-full rounded-lg bg-[#55284A] py-2 text-sm font-semibold text-white transition-all hover:bg-[#452140] active:scale-95"
            >
              Cetak Struk
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
/* =========================================
   AUTH
========================================= */

const token = useCookie("token");

/* =========================================
   STATE
========================================= */

const daftarBarang = ref([]);
const keranjang = ref([]);

const bayar = ref(0);
const search = ref("");

const metodePembayaran = ref("tunai");

const kodeVoucherInput = ref("");
const voucherAktif = ref(null);
const pesanVoucher = ref("");

const memproses = ref(false);
const struk = ref(null);

/* =========================================
   VOUCHER DUMMY
========================================= */

const daftarVoucherDummy = [
  {
    kode: "TAQIYGANTENG",
    tipe: "persen",
    nilai: 10,
    deskripsi: "Diskon 10%",
  },
  {
    kode: "TAQIYSHOLEH",
    tipe: "nominal",
    nilai: 80000,
    deskripsi: "Potongan Rp 80.000",
  },
  {
    kode: "TAQIYBAIK",
    tipe: "persen",
    nilai: 50,
    deskripsi: "Diskon 50%",
  },
];

/* =========================================
   FORMAT RUPIAH
========================================= */

const formatRupiah = (angka) => {
  return Number(angka || 0).toLocaleString("id-ID");
};

/* =========================================
   FILTER BARANG
========================================= */

const barangTerfilter = computed(() => {
  const kata = search.value.trim().toLowerCase();

  if (!kata) {
    return daftarBarang.value;
  }

  return daftarBarang.value.filter((b) => {
    const nama = String(b.nama_barang || "").toLowerCase();
    const kode = String(b.kode_barang || "").toLowerCase();

    return nama.includes(kata) || kode.includes(kata);
  });
});

/* =========================================
   JUMLAH ITEM
========================================= */

const jumlahItem = computed(() => {
  return keranjang.value.reduce((total, item) => total + Number(item.qty), 0);
});

/* =========================================
   LOAD BARANG
========================================= */

const loadBarang = async () => {
  try {
    daftarBarang.value = await $fetch(
      "http://localhost/crud-laravel/public/api/barang",
      {
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      },
    );
  } catch (err) {
    console.error("Gagal mengambil barang:", err);

    if (err?.status === 401) {
      token.value = null;
      navigateTo("/");
    }
  }
};

/* =========================================
   ON MOUNTED
========================================= */

onMounted(() => {
  if (!token.value) {
    navigateTo("/");
    return;
  }

  loadBarang();
});

/* =========================================
   TAMBAH KE KERANJANG
========================================= */

const tambahKeKeranjang = (barang) => {
  if (!barang || Number(barang.stok) <= 0) {
    return;
  }

  const item = keranjang.value.find((i) => i.id === barang.id);

  if (item) {
    if (item.qty < Number(barang.stok)) {
      item.qty++;
    }

    return;
  }

  keranjang.value.push({
    ...barang,
    qty: 1,
  });
};

/* =========================================
   KURANGI QTY
========================================= */

const kurangiQty = (item) => {
  if (!item) return;

  item.qty--;

  if (item.qty <= 0) {
    keranjang.value = keranjang.value.filter((i) => i.id !== item.id);
  }

  // Kalau keranjang kosong, voucher otomatis dihapus
  if (keranjang.value.length === 0) {
    hapusVoucher();
  }
};

/* =========================================
   SUBTOTAL
========================================= */

const subtotal = computed(() => {
  return keranjang.value.reduce(
    (total, item) => total + Number(item.harga) * Number(item.qty),
    0,
  );
});

/* =========================================
   NOMINAL DISKON
========================================= */

const nominalDiskon = computed(() => {
  if (!voucherAktif.value || subtotal.value <= 0) {
    return 0;
  }

  let diskon = 0;

  if (voucherAktif.value.tipe === "persen") {
    diskon = Math.round(
      (subtotal.value * Number(voucherAktif.value.nilai)) / 100,
    );
  }

  if (voucherAktif.value.tipe === "nominal") {
    diskon = Number(voucherAktif.value.nilai);
  }

  // Diskon tidak boleh melebihi subtotal
  return Math.min(diskon, subtotal.value);
});

/* =========================================
   TOTAL AKHIR
========================================= */

const totalAkhir = computed(() => {
  return Math.max(0, subtotal.value - nominalDiskon.value);
});

/* =========================================
   INPUT BAYAR
========================================= */

const onBayarInput = (val) => {
  const clean = String(val || "").replace(/[^\d]/g, "");

  bayar.value = Number(clean) || 0;
};

/* =========================================
   FORMAT INPUT BAYAR
========================================= */

const formatInputBayar = computed(() => {
  if (!bayar.value) {
    return "";
  }

  return formatRupiah(bayar.value);
});

/* =========================================
   KEMBALIAN
========================================= */

const kembalian = computed(() => {
  if (metodePembayaran.value !== "tunai") {
    return 0;
  }

  return bayar.value - totalAkhir.value;
});

/* =========================================
   VALIDASI BAYAR
========================================= */

const bisaBayar = computed(() => {
  if (
    keranjang.value.length === 0 ||
    totalAkhir.value <= 0 ||
    memproses.value
  ) {
    return false;
  }

  // Tunai harus cukup
  if (metodePembayaran.value === "tunai") {
    return bayar.value >= totalAkhir.value;
  }

  // QRIS dan Debit dianggap berhasil
  // untuk simulasi presentasi
  return true;
});

/* =========================================
   TERAPKAN VOUCHER
========================================= */

const terapkanVoucher = () => {
  pesanVoucher.value = "";

  const kodeClean = kodeVoucherInput.value
    .trim()
    .replace(/\s+/g, "")
    .toUpperCase();

  // Tidak ada kode
  if (!kodeClean) {
    voucherAktif.value = null;
    pesanVoucher.value = "Masukkan kode voucher terlebih dahulu.";
    return;
  }

  // Keranjang kosong
  if (keranjang.value.length === 0) {
    voucherAktif.value = null;
    pesanVoucher.value = "Tambahkan barang ke keranjang terlebih dahulu.";
    return;
  }

  // Cari voucher
  const voucher = daftarVoucherDummy.find(
    (v) => String(v.kode).toUpperCase() === kodeClean,
  );

  // Voucher tidak ditemukan
  if (!voucher) {
    voucherAktif.value = null;
    pesanVoucher.value = "Kode voucher tidak valid.";
    return;
  }

  // Aktifkan voucher
  voucherAktif.value = {
    ...voucher,
  };

  kodeVoucherInput.value = kodeClean;

  pesanVoucher.value = `Voucher ${kodeClean} berhasil dipasang!`;
};

/* =========================================
   HAPUS VOUCHER
========================================= */

const hapusVoucher = () => {
  voucherAktif.value = null;
  kodeVoucherInput.value = "";
  pesanVoucher.value = "";
};

/* =========================================
   GANTI METODE PEMBAYARAN
========================================= */

const ubahMetodePembayaran = (metode) => {
  metodePembayaran.value = metode;

  // Kalau bukan tunai, nominal bayar mengikuti total
  if (metode !== "tunai") {
    bayar.value = totalAkhir.value;
  } else {
    bayar.value = 0;
  }
};

/* =========================================
   QRIS
========================================= */

const qrisUrl = computed(() => {
  const data = `PAY-UNIQLO-${totalAkhir.value}`;

  return `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(data)}`;
});

/* =========================================
   PROSES TRANSAKSI
========================================= */

const prosesTransaksi = async () => {
  if (!bisaBayar.value) {
    return;
  }

  memproses.value = true;

  const nominalBayar =
    metodePembayaran.value === "tunai" ? bayar.value : totalAkhir.value;

  // Simpan data untuk struk sebelum keranjang dikosongkan
  const itemsUntukStruk = keranjang.value.map((item) => ({
    ...item,
  }));

  const subtotalTransaksi = subtotal.value;
  const diskonTransaksi = nominalDiskon.value;
  const totalTransaksi = totalAkhir.value;
  const voucherTransaksi = voucherAktif.value ? voucherAktif.value.kode : "";

  try {
    const res = await $fetch(
      "http://localhost/crud-laravel/public/api/transaksi",
      {
        method: "POST",

        headers: {
          Authorization: `Bearer ${token.value}`,
          Accept: "application/json",
          "Content-Type": "application/json",
        },

        body: {
          metode_pembayaran: metodePembayaran.value,

          bayar: nominalBayar,

          kode_voucher: voucherAktif.value ? voucherAktif.value.kode : null,

          diskon: diskonTransaksi,

          items: keranjang.value.map((item) => ({
            id: item.id,
            qty: item.qty,
          })),
        },
      },
    );

    /* ===============================
       BUAT STRUK
    =============================== */

    struk.value = {
      no_nota: res?.data?.no_nota || res?.no_nota || `INV-${Date.now()}`,

      tanggal: new Date(),

      metode: metodePembayaran.value,

      items: itemsUntukStruk,

      subtotal: subtotalTransaksi,

      diskon: diskonTransaksi,

      kodeVoucher: voucherTransaksi,

      total: totalTransaksi,

      bayar: nominalBayar,

      kembali:
        metodePembayaran.value === "tunai"
          ? Math.max(0, nominalBayar - totalTransaksi)
          : 0,
    };

    /* ===============================
       RESET TRANSAKSI
    =============================== */

    keranjang.value = [];
    bayar.value = 0;
    metodePembayaran.value = "tunai";

    hapusVoucher();

    // Refresh stok
    await loadBarang();
  } catch (err) {
    console.error("Transaksi gagal:", err);

    alert(
      err?.data?.message ||
        err?.response?._data?.message ||
        "Transaksi gagal, silakan coba lagi.",
    );
  } finally {
    memproses.value = false;
  }
};

/* =========================================
   CETAK STRUK
========================================= */

const cetakStruk = () => {
  window.print();
};

/* =========================================
   TUTUP STRUK
========================================= */

const tutupStruk = () => {
  struk.value = null;
};

/* =========================================
   FORMAT TANGGAL
========================================= */

const formatTanggal = (date) => {
  return new Date(date).toLocaleString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

/* =========================================
   BATALKAN TRANSAKSI
========================================= */

const batalkanTransaksi = () => {
  if (!confirm("Apakah Ingin membatalkan Transaksi?")) {
    return;
  }

  keranjang.value = [];
  bayar.value = 0;
  metodePembayaran.value = "tunai";

  hapusVoucher();
};

/* =========================================
   LOGOUT
========================================= */

const logout = () => {
  token.value = null;
  navigateTo("/");
};
</script>

<style>
@import url("https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Nunito+Sans:wght@400;600;700&display=swap");

/* =========================================
   BACKGROUND
========================================= */

.pattern-overlay {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;

  background-image: repeating-linear-gradient(
    -35deg,
    transparent 0px,
    transparent 90px,
    rgba(43, 33, 38, 0.04) 90px,
    rgba(43, 33, 38, 0.04) 91px
  );
}

/* =========================================
   CORNER BLOB
========================================= */

.corner-blob {
  position: fixed;
  z-index: 0;
  pointer-events: none;
  opacity: 0.3;
  will-change: border-radius, transform;
}

.corner-blob-a {
  top: -140px;
  left: -140px;

  width: 320px;
  height: 320px;

  background: #e1d26a;

  border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%;

  animation: morph-c 10s ease-in-out infinite;
}

.corner-blob-b {
  bottom: -160px;
  right: -160px;

  width: 360px;
  height: 360px;

  background: #ff8d7d;

  border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%;

  animation: morph-a 12s ease-in-out infinite;
}

/* =========================================
   ANIMATION
========================================= */

@keyframes morph-a {
  0%,
  100% {
    border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%;

    transform: rotate(0deg);
  }

  50% {
    border-radius: 55% 45% 40% 60% / 55% 50% 50% 45%;

    transform: rotate(6deg);
  }
}

@keyframes morph-c {
  0%,
  100% {
    border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%;

    transform: translateY(0);
  }

  50% {
    border-radius: 45% 55% 60% 40% / 45% 55% 45% 55%;

    transform: translateY(8px);
  }
}

/* =========================================
   CART BOUNCE
========================================= */

@keyframes bounce-once {
  0% {
    transform: scale(1);
  }

  30% {
    transform: scale(1.35);
  }

  60% {
    transform: scale(0.9);
  }

  100% {
    transform: scale(1);
  }
}

.animate-bounce-once {
  animation: bounce-once 280ms ease-out;
}

/* =========================================
   SCROLLBAR
========================================= */

::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: transparent;
}

::-webkit-scrollbar-thumb {
  background: #dcd3c4;
  border-radius: 999px;
}

::-webkit-scrollbar-thumb:hover {
  background: #c8bdae;
}

/* =========================================
   PRINT
========================================= */

@media print {
  body * {
    visibility: hidden;
  }

  #struk-print-wrapper,
  #struk-print-wrapper * {
    visibility: visible;
  }

  #struk-print-wrapper {
    position: fixed;
    inset: 0;

    display: flex;

    align-items: flex-start;
    justify-content: center;

    padding-top: 24px;

    background: transparent !important;
  }

  #struk-area {
    width: 320px;

    border-radius: 0 !important;

    box-shadow: none !important;
  }
}
</style>
