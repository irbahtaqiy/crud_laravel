<template>
  <div class="relative min-h-screen bg-[#ECE5DA] font-['Nunito_Sans']">
    <div class="pattern-overlay" />
    <div class="corner-blob corner-blob-a" />
    <div class="corner-blob corner-blob-b" />

    <!-- Header -->
    <header class="sticky top-0 z-10 border-b border-[#E4DDD1] bg-[#FFFDF9]/85 backdrop-blur">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div class="flex items-center gap-2">
          <img src="/logo-uniqlo.png" alt="UNIQLO" class="h-8 w-8 rounded-lg object-cover shadow-sm" />
          <h1 class="font-['Fraunces'] text-[15px] font-semibold tracking-tight text-[#2B2126]">Riwayat · Uniqlo</h1>
        </div>

        <nav class="flex items-center gap-1">
          <NuxtLink
            to="/kasir"
            class="rounded-md px-3 py-1.5 text-sm font-medium text-[#8A7A6D] transition-colors hover:bg-[#F4EFE5] hover:text-[#2B2126]"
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
            class="rounded-md bg-[#55284A] px-3 py-1.5 text-sm font-medium text-white"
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

    <main class="relative z-[1] mx-auto max-w-6xl px-6 py-10">
      <div class="mb-8 flex items-end justify-between">
        <div>
          <h2 class="font-['Fraunces'] text-2xl font-semibold tracking-tight text-[#2B2126]">Riwayat Transaksi</h2>
          <p class="mt-1 text-sm text-[#8A7A6D]">
            {{ transaksiTerfilter.length }} transaksi ditemukan
          </p>
        </div>
      </div>

      <!-- Ringkasan -->
      <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-4 shadow-sm transition-shadow hover:shadow-md">
          <p class="text-xs font-medium text-[#8A7A6D]">Total Transaksi</p>
          <p class="mt-1 text-xl font-semibold tracking-tight text-[#2B2126]">{{ transaksiTerfilter.length }}</p>
        </div>
        <div class="rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-4 shadow-sm transition-shadow hover:shadow-md">
          <p class="text-xs font-medium text-[#8A7A6D]">Total Omzet</p>
          <p class="mt-1 text-xl font-semibold tracking-tight text-[#C24C3F]">Rp {{ totalOmzet.toLocaleString('id-ID') }}</p>
        </div>
        <div class="rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-4 shadow-sm transition-shadow hover:shadow-md">
          <p class="text-xs font-medium text-[#8A7A6D]">Rata-rata / Transaksi</p>
          <p class="mt-1 text-xl font-semibold tracking-tight text-[#2B2126]">Rp {{ rataRata.toLocaleString('id-ID') }}</p>
        </div>
      </div>

      <!-- Filter -->
      <div class="mb-4 flex flex-wrap items-end gap-3 rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-4 shadow-sm">
        <div>
          <label class="mb-1 block text-xs font-medium text-[#8A7A6D]">Dari Tanggal</label>
          <input
            v-model="filter.dari"
            type="date"
            class="rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
          />
        </div>
        <div>
          <label class="mb-1 block text-xs font-medium text-[#8A7A6D]">Sampai Tanggal</label>
          <input
            v-model="filter.sampai"
            type="date"
            class="rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
          />
        </div>
        <div class="relative flex-1 min-w-[180px]">
          <label class="mb-1 block text-xs font-medium text-[#8A7A6D]">Cari No Nota</label>
          <input
            v-model="filter.cari"
            type="text"
            placeholder="TRX-..."
            class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
          />
        </div>
        <button
          @click="resetFilter"
          class="rounded-lg px-3 py-2 text-sm font-medium text-[#8A7A6D] transition-colors hover:bg-[#F4EFE5] hover:text-[#55284A]"
        >
          Reset Filter
        </button>
      </div>

      <!-- Tabel Riwayat -->
      <div class="overflow-hidden rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] shadow-sm">
        <table class="w-full text-left text-sm">
          <thead>
            <tr class="border-b border-[#EEE7DA] bg-[#F4EFE5]/60">
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">No Nota</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Tanggal</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Total</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Bayar</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Kembali</th>
              <th class="px-5 py-3 text-right font-medium text-[#8A7A6D]">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="px-5 py-10 text-center text-sm text-[#A69A8C]">
                Memuat riwayat transaksi...
              </td>
            </tr>
            <tr v-else-if="transaksiTerfilter.length === 0">
              <td colspan="6" class="px-5 py-10 text-center text-sm text-[#A69A8C]">
                Tidak ada transaksi yang cocok dengan filter.
              </td>
            </tr>
            <tr
              v-for="t in transaksiTerfilter"
              v-else
              :key="t.id"
              class="border-b border-[#F0E9DC] last:border-0 hover:bg-[#F4EFE5]/70"
            >
              <td class="px-5 py-3 font-mono text-xs font-medium text-[#8A7A6D]">{{ t.no_nota }}</td>
              <td class="px-5 py-3 text-[#8A7A6D]">{{ formatTanggal(t.created_at) }}</td>
              <td class="px-5 py-3 font-medium text-[#2B2126]">Rp {{ t.total_harga.toLocaleString('id-ID') }}</td>
              <td class="px-5 py-3 text-[#8A7A6D]">Rp {{ t.bayar.toLocaleString('id-ID') }}</td>
              <td class="px-5 py-3 text-[#8A7A6D]">Rp {{ t.kembali.toLocaleString('id-ID') }}</td>
              <td class="px-5 py-3 text-right">
                <button
                  @click="lihatDetail(t)"
                  class="rounded-md px-2.5 py-1 text-xs font-medium text-[#55284A] transition-colors hover:bg-[#F4EFE5]"
                >
                  Detail
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>

    <!-- Modal Detail (ringkas, tanpa rincian item karena belum tersimpan di backend) -->
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-100 ease-in"
      leave-to-class="opacity-0"
    >
      <div
        v-if="detailAktif"
        class="fixed inset-0 z-20 flex items-center justify-center bg-[#2B2126]/45 px-4"
        @click.self="detailAktif = null"
      >
        <div class="w-full max-w-sm rounded-xl bg-[#FFFDF9] p-6 shadow-lg">
          <div class="mb-4 flex items-center justify-between">
            <h3 class="font-['Fraunces'] text-base font-semibold tracking-tight text-[#2B2126]">Detail Transaksi</h3>
            <button @click="detailAktif = null" class="text-[#A69A8C] transition-colors hover:text-[#2B2126]">✕</button>
          </div>

          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-[#8A7A6D]">No Nota</span>
              <span class="font-medium text-[#2B2126]">{{ detailAktif.no_nota }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#8A7A6D]">Tanggal</span>
              <span class="font-medium text-[#2B2126]">{{ formatTanggal(detailAktif.created_at) }}</span>
            </div>
            <div class="my-2 border-t border-dashed border-[#DCD3C4]" />
            <div class="flex justify-between">
              <span class="text-[#8A7A6D]">Total</span>
              <span class="font-semibold text-[#C24C3F]">Rp {{ detailAktif.total_harga.toLocaleString('id-ID') }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#8A7A6D]">Bayar</span>
              <span class="text-[#2B2126]">Rp {{ detailAktif.bayar.toLocaleString('id-ID') }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#8A7A6D]">Kembali</span>
              <span class="text-[#2B2126]">Rp {{ detailAktif.kembali.toLocaleString('id-ID') }}</span>
            </div>
          </div>

          <p class="mt-4 rounded-lg bg-[#F4EFE5] px-3 py-2 text-xs text-[#A69A8C]">
            Rincian barang belum tersimpan di sistem — hanya ringkasan transaksi yang tersedia.
          </p>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
const token = useCookie('token')

const semuaTransaksi = ref([])
const loading = ref(false)
const detailAktif = ref(null)

const filter = ref({
  dari: '',
  sampai: '',
  cari: ''
})

const transaksiTerfilter = computed(() => {
  return semuaTransaksi.value.filter(t => {
    const tanggal = t.created_at?.slice(0, 10)

    if (filter.value.dari && tanggal < filter.value.dari) return false
    if (filter.value.sampai && tanggal > filter.value.sampai) return false
    if (filter.value.cari && !t.no_nota.toLowerCase().includes(filter.value.cari.toLowerCase())) return false

    return true
  })
})

const totalOmzet = computed(() => {
  return transaksiTerfilter.value.reduce((sum, t) => sum + t.total_harga, 0)
})

const rataRata = computed(() => {
  if (transaksiTerfilter.value.length === 0) return 0
  return Math.round(totalOmzet.value / transaksiTerfilter.value.length)
})

const resetFilter = () => {
  filter.value = { dari: '', sampai: '', cari: '' }
}

const lihatDetail = (t) => {
  detailAktif.value = t
}

const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const loadRiwayat = async () => {
  loading.value = true
  try {
    semuaTransaksi.value = await $fetch('http://localhost/crud-laravel/public/api/transaksi', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
  } catch (err) {
    if (err.status === 401) navigateTo('/')
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (!token.value) navigateTo('/')
  loadRiwayat()
})

const logout = () => {
  token.value = null
  navigateTo('/')
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Nunito+Sans:wght@400;600;700&display=swap');

.pattern-overlay {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  background-image: repeating-linear-gradient(
    -35deg,
    transparent 0px,
    transparent 90px,
    rgba(43,33,38,0.04) 90px,
    rgba(43,33,38,0.04) 91px
  );
}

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
  background: #E1D26A;
  border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%;
  animation: morph-c 10s ease-in-out infinite;
}
.corner-blob-b {
  bottom: -160px;
  right: -160px;
  width: 360px;
  height: 360px;
  background: #FF8D7D;
  border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%;
  animation: morph-a 12s ease-in-out infinite;
}
@keyframes morph-a {
  0%, 100% { border-radius: 42% 58% 68% 32% / 45% 40% 60% 55%; transform: rotate(0deg); }
  50% { border-radius: 55% 45% 40% 60% / 55% 50% 50% 45%; transform: rotate(6deg); }
}
@keyframes morph-c {
  0%, 100% { border-radius: 55% 45% 40% 60% / 60% 45% 55% 40%; transform: translateY(0); }
  50% { border-radius: 45% 55% 60% 40% / 45% 55% 45% 55%; transform: translateY(8px); }
}
</style>