<script setup>
import { ref, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import StafLayout from '@/Layouts/StafLayout.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
  records: {
    type: Object,
    required: true,
  },
  summary: {
    type: Object,
    default: () => ({
      total: 0,
      daring: 0,
      luring: 0,
      diajukan: 0,
      diproses: 0,
      perlu_perbaikan: 0,
      siap_diambil: 0,
      selesai: 0,
      ditolak: 0,
      daring_percentage: 0,
      luring_percentage: 0,
      completion_rate: 0,
    }),
  },
  filters: {
    type: Object,
    default: () => ({}),
  },
  letterTypes: {
    type: Array,
    default: () => [],
  },
  statuses: {
    type: Array,
    default: () => [],
  },
  channels: {
    type: Array,
    default: () => [],
  },
});

const page = usePage();

function normalizeUrl(url) {
  if (!url) return null;
  if (typeof window !== 'undefined' && window.location.protocol === 'https:') {
    return url.replace(/^http:\/\//i, 'https://');
  }
  return url;
}

function goToPage(url) {
  const target = normalizeUrl(url);
  if (!target) return;
  router.get(target, {}, { preserveScroll: true, preserveState: true });
}
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.role === 'admin');
const ActiveLayout = computed(() => (isAdmin.value ? AdminLayout : StafLayout));

// Filter form local state
const formFilters = ref({
  start_date: props.filters.start_date || '',
  end_date: props.filters.end_date || '',
  letter_type_id: props.filters.letter_type_id || '',
  status: props.filters.status || '',
  channel: props.filters.channel || '',
  search: props.filters.search || '',
});

function applyFilters() {
  const query = {};
  for (const [key, value] of Object.entries(formFilters.value)) {
    if (value !== '' && value !== null) {
      query[key] = value;
    }
  }
  router.get('/staf/laporan', query, {
    preserveState: true,
    preserveScroll: true,
  });
}

function resetFilters() {
  formFilters.value = {
    start_date: '',
    end_date: '',
    letter_type_id: '',
    status: '',
    channel: '',
    search: '',
  };
  router.get('/staf/laporan', {}, {
    preserveState: true,
    preserveScroll: true,
  });
}

// Build export URL with active filter queries
function getExportUrl(format) {
  const params = new URLSearchParams();
  params.set('format', format);
  for (const [key, value] of Object.entries(formFilters.value)) {
    if (value !== '' && value !== null) {
      params.set(key, value);
    }
  }
  return `/staf/laporan/export?${params.toString()}`;
}
</script>

<template>
  <Head title="Laporan & Ekspor Pelayanan Desa" />

  <component :is="ActiveLayout">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
      <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
          Laporan & Rekapitulasi Pelayanan
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
          Rekapitulasi berkas pengajuan surat administrasi warga, analisis kanal pelayanan, serta ekspor laporan ke Excel dan PDF.
        </p>
      </div>

      <!-- Action Buttons: Export Excel & PDF -->
      <div class="flex items-center gap-2.5 self-start md:self-auto">
        <a
          :href="getExportUrl('excel')"
          target="_blank"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-xs hover:shadow-md transition-all active:scale-95"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Ekspor Excel (.xlsx)</span>
        </a>

        <a
          :href="getExportUrl('pdf')"
          target="_blank"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-xs hover:shadow-md transition-all active:scale-95"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          <span>Ekspor PDF</span>
        </a>
      </div>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
      <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pengajuan</span>
        <p class="text-2xl font-black text-slate-800 mt-1">{{ summary.total }}</p>
        <span class="text-[11px] text-slate-400">Dalam filter</span>
      </div>

      <div class="bg-white p-4 rounded-2xl border border-emerald-200/80 shadow-xs bg-emerald-50/20">
        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Selesai</span>
        <p class="text-2xl font-black text-emerald-700 mt-1">{{ summary.selesai }}</p>
        <span class="text-[11px] text-emerald-600 font-semibold">{{ summary.completion_rate }}% tuntas</span>
      </div>

      <div class="bg-white p-4 rounded-2xl border border-amber-200/80 shadow-xs bg-amber-50/20">
        <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Dalam Proses</span>
        <p class="text-2xl font-black text-amber-700 mt-1">{{ summary.diproses }}</p>
        <span class="text-[11px] text-amber-600 font-medium">Antrean aktif</span>
      </div>

      <div class="bg-white p-4 rounded-2xl border border-rose-200/80 shadow-xs bg-rose-50/20">
        <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">Ditolak</span>
        <p class="text-2xl font-black text-rose-700 mt-1">{{ summary.ditolak }}</p>
        <span class="text-[11px] text-rose-600 font-medium">Tidak memenuhi</span>
      </div>

      <div class="bg-white p-4 rounded-2xl border border-teal-200/80 shadow-xs bg-teal-50/20">
        <span class="text-[11px] font-bold text-teal-700 uppercase tracking-wider block">Kanal Daring</span>
        <p class="text-2xl font-black text-teal-700 mt-1">{{ summary.daring }}</p>
        <span class="text-[11px] text-teal-600 font-semibold">{{ summary.daring_percentage }}% online</span>
      </div>

      <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Kanal Luring</span>
        <p class="text-2xl font-black text-slate-700 mt-1">{{ summary.luring }}</p>
        <span class="text-[11px] text-slate-500 font-semibold">{{ summary.luring_percentage }}% kantor</span>
      </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs mb-6">
      <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
        <span>Filter Periode & Kriteria Laporan</span>
      </div>

      <form @submit.prevent="applyFilters" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <!-- Start Date -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-600 mb-1">Dari Tanggal</label>
          <input
            v-model="formFilters.start_date"
            type="date"
            class="w-full text-xs rounded-xl border-slate-200 px-3 py-2 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
          />
        </div>

        <!-- End Date -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
          <input
            v-model="formFilters.end_date"
            type="date"
            class="w-full text-xs rounded-xl border-slate-200 px-3 py-2 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
          />
        </div>

        <!-- Jenis Surat -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Layanan Surat</label>
          <select
            v-model="formFilters.letter_type_id"
            class="w-full text-xs rounded-xl border-slate-200 px-3 py-2 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
          >
            <option value="">Semua Jenis Surat</option>
            <option v-for="type in letterTypes" :key="type.id" :value="type.id">
              [{{ type.code }}] {{ type.name }}
            </option>
          </select>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Pengajuan</label>
          <select
            v-model="formFilters.status"
            class="w-full text-xs rounded-xl border-slate-200 px-3 py-2 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
          >
            <option value="">Semua Status</option>
            <option v-for="st in statuses" :key="st.value" :value="st.value">
              {{ st.label }}
            </option>
          </select>
        </div>

        <!-- Channel -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kanal Pengajuan</label>
          <select
            v-model="formFilters.channel"
            class="w-full text-xs rounded-xl border-slate-200 px-3 py-2 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
          >
            <option value="">Semua Kanal</option>
            <option v-for="ch in channels" :key="ch.value" :value="ch.value">
              {{ ch.label }}
            </option>
          </select>
        </div>

        <!-- Tombol Filter & Reset -->
        <div class="flex items-end gap-2">
          <button
            type="submit"
            class="flex-1 px-4 py-2 text-xs font-semibold rounded-xl bg-slate-800 hover:bg-slate-900 text-white transition-colors"
          >
            Terapkan
          </button>
          <button
            type="button"
            @click="resetFilters"
            class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors"
            title="Reset Filter"
          >
            Reset
          </button>
        </div>
      </form>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
      <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
        <div>
          <h2 class="text-base font-bold text-slate-800">Daftar Rekap Pengajuan Surat</h2>
          <p class="text-xs text-slate-500">Menampilkan {{ records.total }} total berkas pengajuan sesuai kriteria filter</p>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50/75 border-b border-slate-100 text-[11px] uppercase font-bold text-slate-500 tracking-wider">
            <tr>
              <th class="py-3 px-4">No. Registrasi</th>
              <th class="py-3 px-4">Tanggal Pengajuan</th>
              <th class="py-3 px-4">Pemohon</th>
              <th class="py-3 px-4">Jenis Surat</th>
              <th class="py-3 px-4 text-center">Kanal</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-4">Nomor Surat</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="records.data.length === 0">
              <td colspan="7" class="py-12 text-center text-slate-400">
                Tidak ada data pengajuan dalam periode atau kriteria yang dipilih.
              </td>
            </tr>

            <tr
              v-for="req in records.data"
              :key="req.id"
              class="hover:bg-slate-50/70 transition-colors"
            >
              <td class="py-3 px-4 font-mono font-bold text-slate-800">
                <a
                  :href="`/staf/pengajuan/${req.id}`"
                  class="text-emerald-700 hover:underline"
                >
                  {{ req.registration_no }}
                </a>
              </td>
              <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                {{ req.created_at ? new Date(req.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-' }}
              </td>
              <td class="py-3 px-4">
                <div class="font-semibold text-slate-800">{{ req.resident?.name ?? '-' }}</div>
                <div class="text-[11px] text-slate-400 font-mono">{{ req.resident?.nik ?? '-' }}</div>
              </td>
              <td class="py-3 px-4">
                <span class="font-medium text-slate-700">{{ req.letter_type?.name ?? '-' }}</span>
              </td>
              <td class="py-3 px-4 text-center">
                <span
                  class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-md"
                  :class="req.channel === 'daring' ? 'bg-teal-50 text-teal-700 border border-teal-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60'"
                >
                  {{ req.channel }}
                </span>
              </td>
              <td class="py-3 px-4 text-center">
                <StatusBadge :status="req.status" />
              </td>
              <td class="py-3 px-4 text-slate-600 font-mono text-xs">
                {{ req.letter_number || '-' }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="records.links && records.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between gap-4">
        <span class="text-xs text-slate-500">
          Menampilkan {{ records.from || 0 }} - {{ records.to || 0 }} dari {{ records.total }} data
        </span>
        <div class="relative z-10 flex items-center gap-1">
          <template v-for="(link, idx) in records.links" :key="idx">
            <button
              v-if="link.url"
              type="button"
              @click="goToPage(link.url)"
              v-html="link.label"
              class="px-2.5 py-1 text-xs rounded-lg transition-colors cursor-pointer"
              :class="link.active ? 'bg-emerald-600 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
            />
            <button
              v-else
              type="button"
              disabled
              v-html="link.label"
              class="px-2.5 py-1 text-xs rounded-lg text-slate-400 opacity-40 cursor-not-allowed pointer-events-none"
            />
          </template>
        </div>
      </div>
    </div>
  </component>
</template>
