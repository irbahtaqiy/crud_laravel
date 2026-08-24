<template>
  <div class="relative min-h-screen bg-[#ECE5DA] font-['Nunito_Sans']">
    <div class="pattern-overlay" />
    <div class="corner-blob corner-blob-a" />
    <div class="corner-blob corner-blob-b" />

    <!-- Header -->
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
            Kelola Barang · Uniqlo
          </h1>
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
            class="rounded-md bg-[#55284A] px-3 py-1.5 text-sm font-medium text-white"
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

    <main class="relative z-[1] mx-auto max-w-6xl px-6 py-10">
      <div class="mb-8 flex items-end justify-between">
        <div>
          <h2
            class="font-['Fraunces'] text-2xl font-semibold tracking-tight text-[#2B2126]"
          >
            Master Data Barang
          </h2>
          <p class="mt-1 text-sm text-[#8A7A6D]">
            {{ barangList.length }} item terdaftar di gudang
          </p>
        </div>
      </div>

      <!-- Form Tambah Barang -->
      <form
        @submit.prevent="simpanBarang"
        class="mb-8 rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] p-5 shadow-sm"
      >
        <p class="mb-4 text-sm font-medium text-[#2B2126]">
          Tambah barang baru
        </p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
          <div class="lg:col-span-1">
            <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
              >Kode</label
            >
            <input
              v-model="form.kode_barang"
              placeholder="BRG-001"
              class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
              required
            />
          </div>
          <div class="lg:col-span-1">
            <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
              >Nama Barang</label
            >
            <input
              v-model="form.nama_barang"
              placeholder="Nama barang"
              class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
              required
            />
          </div>
          <div class="lg:col-span-1">
            <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
              >Harga (Rp)</label
            >
            <input
              v-model.number="form.harga"
              type="number"
              min="0"
              placeholder="0"
              class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
              required
            />
          </div>
          <div class="lg:col-span-1">
            <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
              >Stok</label
            >
            <input
              v-model.number="form.stok"
              type="number"
              min="0"
              placeholder="0"
              class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] placeholder:text-[#A69A8C] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
              required
            />
          </div>
          <div class="lg:col-span-2">
            <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
              >Gambar</label
            >
            <div class="flex items-center gap-2">
              <input
                type="file"
                accept="image/*"
                @change="pilihGambar($event)"
                class="block w-full text-xs text-[#8A7A6D] file:mr-3 file:rounded-md file:border-0 file:bg-[#F4EFE5] file:px-3 file:py-2 file:text-xs file:font-medium file:text-[#55284A]"
              />
            </div>
            <div
              v-if="form.gambarPreview"
              class="mt-2 flex items-center gap-2 text-xs text-[#2B2126]"
            >
              <img
                :src="form.gambarPreview"
                alt="Preview barang"
                class="h-10 w-10 rounded-md object-cover border border-[#E4DDD1]"
              />
              <span class="truncate">{{
                form.gambarName || "Preview gambar"
              }}</span>
            </div>
          </div>
          <div class="flex items-end lg:col-span-1">
            <button
              type="submit"
              :disabled="saving"
              class="w-full rounded-lg bg-[#55284A] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#452140] active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60"
            >
              {{ saving ? "Menyimpan..." : "+ Tambah Barang" }}
            </button>
          </div>
        </div>
      </form>

      <!-- Tabel Data Barang -->
      <div
        class="overflow-hidden rounded-xl border border-[#EEE7DA] bg-[#FFFDF9] shadow-sm"
      >
        <table class="w-full text-left text-sm">
          <thead>
            <tr class="border-b border-[#EEE7DA] bg-[#F4EFE5]/60">
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Gambar</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Kode</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Nama Barang</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Harga</th>
              <th class="px-5 py-3 font-medium text-[#8A7A6D]">Stok</th>
              <th class="px-5 py-3 text-right font-medium text-[#8A7A6D]">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td
                colspan="6"
                class="px-5 py-10 text-center text-sm text-[#A69A8C]"
              >
                Memuat data...
              </td>
            </tr>
            <tr v-else-if="barangList.length === 0">
              <td
                colspan="6"
                class="px-5 py-10 text-center text-sm text-[#A69A8C]"
              >
                Belum ada barang. Tambahkan barang pertama di atas.
              </td>
            </tr>
            <tr
              v-for="b in barangList"
              v-else
              :key="b.id"
              class="border-b border-[#F0E9DC] last:border-0 hover:bg-[#F4EFE5]/70"
            >
              <td class="px-5 py-3">
                <img
                  v-if="getBarangImageUrl(b.gambar)"
                  :src="getBarangImageUrl(b.gambar)"
                  :alt="b.nama_barang"
                  class="h-12 w-12 rounded-lg object-cover border border-[#E4DDD1] bg-[#F8F5F1]"
                />
                <div
                  v-else
                  class="flex h-12 w-12 items-center justify-center rounded-lg border border-dashed border-[#E4DDD1] bg-[#F8F5F1] text-[10px] text-[#A69A8C]"
                >
                  No Img
                </div>
              </td>
              <td
                class="px-5 py-3 font-mono text-xs font-medium text-[#8A7A6D]"
              >
                {{ b.kode_barang }}
              </td>
              <td class="px-5 py-3 font-medium text-[#2B2126]">
                {{ b.nama_barang }}
              </td>
              <td class="px-5 py-3 text-[#2B2126]">
                Rp {{ b.harga.toLocaleString("id-ID") }}
              </td>
              <td class="px-5 py-3">
                <span
                  class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium"
                  :class="stokBadgeClass(b.stok)"
                >
                  <span
                    class="h-1.5 w-1.5 rounded-full"
                    :class="stokDotClass(b.stok)"
                  />
                  {{ b.stok }} unit
                </span>
              </td>
              <td class="px-5 py-3 text-right">
                <div class="inline-flex items-center gap-1">
                  <button
                    @click="editBarang(b)"
                    class="rounded-md px-2.5 py-1 text-xs font-medium text-[#55284A] transition-colors hover:bg-[#F4EFE5]"
                  >
                    Edit
                  </button>
                  <button
                    @click="hapusBarang(b.id)"
                    class="rounded-md px-2.5 py-1 text-xs font-medium text-red-600 transition-colors hover:bg-red-50"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>

    <!-- Modal Edit Barang -->
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-100 ease-in"
      leave-to-class="opacity-0"
    >
      <div
        v-if="editForm"
        class="fixed inset-0 z-20 flex items-center justify-center bg-[#2B2126]/45 px-4"
        @click.self="tutupEdit"
      >
        <div class="w-full max-w-md rounded-xl bg-[#FFFDF9] p-6 shadow-lg">
          <div class="mb-4 flex items-center justify-between">
            <h3
              class="font-['Fraunces'] text-base font-semibold tracking-tight text-[#2B2126]"
            >
              Edit Barang
            </h3>
            <button
              @click="tutupEdit"
              class="text-[#A69A8C] transition-colors hover:text-[#2B2126]"
            >
              ✕
            </button>
          </div>

          <form @submit.prevent="simpanEdit" class="space-y-3">
            <div>
              <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
                >Kode</label
              >
              <input
                v-model="editForm.kode_barang"
                class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
                required
              />
            </div>
            <div>
              <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
                >Nama Barang</label
              >
              <input
                v-model="editForm.nama_barang"
                class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
                required
              />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
                  >Harga (Rp)</label
                >
                <input
                  v-model.number="editForm.harga"
                  type="number"
                  min="0"
                  class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
                  required
                />
              </div>
              <div>
                <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
                  >Stok</label
                >
                <input
                  v-model.number="editForm.stok"
                  type="number"
                  min="0"
                  class="w-full rounded-lg border border-[#E4DDD1] px-3 py-2 text-sm text-[#2B2126] transition-shadow focus:border-[#55284A] focus:outline-none focus:ring-2 focus:ring-[#55284A]/10"
                  required
                />
              </div>
            </div>

            <div>
              <label class="mb-1 block text-xs font-medium text-[#8A7A6D]"
                >Gambar Baru</label
              >
              <input
                type="file"
                accept="image/*"
                @change="pilihGambarEdit($event)"
                class="block w-full text-xs text-[#8A7A6D] file:mr-3 file:rounded-md file:border-0 file:bg-[#F4EFE5] file:px-3 file:py-2 file:text-xs file:font-medium file:text-[#55284A]"
              />
              <div
                v-if="editForm.gambar || editForm.gambarPreview"
                class="mt-2 flex items-center gap-2"
              >
                <img
                  :src="
                    editForm.gambarPreview || getBarangImageUrl(editForm.gambar)
                  "
                  alt="Preview gambar barang"
                  class="h-12 w-12 rounded-lg object-cover border border-[#E4DDD1] bg-[#F8F5F1]"
                />
                <span class="text-xs text-[#8A7A6D]">{{
                  editForm.gambarName || "Gambar saat ini"
                }}</span>
              </div>
            </div>

            <div class="mt-2 flex gap-2">
              <button
                type="button"
                @click="tutupEdit"
                class="w-full rounded-lg border border-[#E4DDD1] py-2 text-sm font-medium text-[#8A7A6D] transition-all hover:bg-[#F4EFE5] active:scale-95"
              >
                Batal
              </button>
              <button
                type="submit"
                :disabled="updating"
                class="w-full rounded-lg bg-[#55284A] py-2 text-sm font-semibold text-white transition-all hover:bg-[#452140] active:scale-95 disabled:cursor-not-allowed disabled:opacity-60"
              >
                {{ updating ? "Menyimpan..." : "Simpan Perubahan" }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
const token = useCookie("token");

const barangList = ref([]);
const loading = ref(false);
const saving = ref(false);
const updating = ref(false);
const editForm = ref(null);

const form = ref({
  kode_barang: "",
  nama_barang: "",
  harga: "",
  stok: "",
  gambar: null,
  gambarName: "",
  gambarPreview: "",
});

const getBarangImageUrl = (path) => {
  if (!path) return "";
  if (/^https?:\/\//i.test(path)) return path;
  return `http://localhost/crud-laravel/public/storage/${path.replace(/^\/+/, "")}`;
};

const pilihGambar = (event) => {
  const file = event.target.files?.[0];
  if (!file) return;

  form.value.gambar = file;
  form.value.gambarName = file.name;
  form.value.gambarPreview = URL.createObjectURL(file);
};

const pilihGambarEdit = (event) => {
  const file = event.target.files?.[0];
  if (!file) return;

  editForm.value.gambar = file;
  editForm.value.gambarName = file.name;
  editForm.value.gambarPreview = URL.createObjectURL(file);
};

const stokBadgeClass = (stok) => {
  if (stok <= 5) return "bg-red-50 text-red-700";
  if (stok <= 1000) return "bg-amber-50 text-amber-700";
  return "bg-emerald-50 text-emerald-700";
};

const stokDotClass = (stok) => {
  if (stok <= 5) return "bg-red-500";
  if (stok <= 1000) return "bg-amber-500";
  return "bg-emerald-500";
};

const loadBarang = async () => {
  loading.value = true;
  try {
    barangList.value = await $fetch(
      "http://localhost/crud-laravel/public/api/barang",
      {
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      },
    );
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  if (!token.value) {
    navigateTo("/");
  }

  loadBarang();
});

const simpanBarang = async () => {
  saving.value = true;
  try {
    const payload = new FormData();
    payload.append("kode_barang", form.value.kode_barang);
    payload.append("nama_barang", form.value.nama_barang);
    payload.append("harga", String(form.value.harga));
    payload.append("stok", String(form.value.stok));

    if (form.value.gambar) {
      payload.append("gambar", form.value.gambar);
    }

    await $fetch("http://localhost/crud-laravel/public/api/barang", {
      method: "POST",
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: payload,
    });

    form.value = {
      kode_barang: "",
      nama_barang: "",
      harga: "",
      stok: "",
      gambar: null,
      gambarName: "",
      gambarPreview: "",
    };

    await loadBarang();
  } finally {
    saving.value = false;
  }
};

const editBarang = (b) => {
  editForm.value = {
    ...b,
    gambar: b.gambar || null,
    gambarName: b.gambar ? b.gambar.split("/").pop() : "",
    gambarPreview: b.gambar ? getBarangImageUrl(b.gambar) : "",
  };
};

const tutupEdit = () => {
  editForm.value = null;
};

const simpanEdit = async () => {
  updating.value = true;
  try {
    const payload = new FormData();
    payload.append("kode_barang", editForm.value.kode_barang);
    payload.append("nama_barang", editForm.value.nama_barang);
    payload.append("harga", String(editForm.value.harga));
    payload.append("stok", String(editForm.value.stok));

    if (editForm.value.gambar instanceof File) {
      payload.append("gambar", editForm.value.gambar);
    }

    await $fetch(
      `http://localhost/crud-laravel/public/api/barang/${editForm.value.id}`,
      {
        method: "PUT",
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
        body: payload,
      },
    );

    editForm.value = null;
    await loadBarang();
  } finally {
    updating.value = false;
  }
};

const hapusBarang = async (id) => {
  if (confirm("Yakin ingin menghapus barang ini?")) {
    await $fetch(`http://localhost/crud-laravel/public/api/barang/${id}`, {
      method: "DELETE",
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    });

    loadBarang();
  }
};

const logout = () => {
  token.value = null;
  navigateTo("/");
};
</script>

<style>
@import url("https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Nunito+Sans:wght@400;600;700&display=swap");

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
</style>
