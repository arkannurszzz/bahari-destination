<template>
  <div class="min-h-screen bg-bg-primary py-24 px-6">
    <div class="max-w-container mx-auto">
      <!-- Page Header -->
      <div class="text-center mb-12">
        <h1 class="text-h1-mobile md:text-h1-desktop font-heading font-bold mb-4 text-text-primary">
          Semua Destinasi
        </h1>
        <p class="text-body-mobile md:text-body-desktop text-text-secondary max-w-2xl mx-auto">
          Jelajahi {{ totalDestinations }} destinasi wisata bahari di seluruh Indonesia
        </p>
      </div>

      <!-- Filters Section -->
      <div class="mb-12">
        <div class="bg-bg-surface rounded-2xl p-6 border-2 border-border-subtle shadow-lg">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Search -->
            <div>
              <label class="block text-caption font-medium text-text-secondary mb-2">
                Cari Destinasi
              </label>
              <div class="relative">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Nama atau lokasi..."
                  class="w-full p-3 pl-10 rounded-lg bg-bg-primary text-text-primary border-2 border-border-subtle focus:border-accent-primary focus:ring-2 focus:ring-accent-primary focus:ring-opacity-20 transition-all duration-200"
                />
                <Icon name="mdi:magnify" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-secondary" />
              </div>
            </div>

            <!-- Category Filter -->
            <div>
              <label class="block text-caption font-medium text-text-secondary mb-2">
                Kategori
              </label>
              <select
                v-model="selectedCategory"
                class="w-full p-3 rounded-lg bg-bg-primary text-text-primary border-2 border-border-subtle focus:border-accent-primary focus:ring-2 focus:ring-accent-primary focus:ring-opacity-20 transition-all duration-200 appearance-none cursor-pointer"
              >
                <option value="">Semua Kategori</option>
                <option v-for="cat in availableCategories" :key="cat" :value="cat">
                  {{ cat }}
                </option>
              </select>
            </div>

            <!-- Location Filter -->
            <div>
              <label class="block text-caption font-medium text-text-secondary mb-2">
                Lokasi
              </label>
              <select
                v-model="selectedLocation"
                class="w-full p-3 rounded-lg bg-bg-primary text-text-primary border-2 border-border-subtle focus:border-accent-primary focus:ring-2 focus:ring-accent-primary focus:ring-opacity-20 transition-all duration-200 appearance-none cursor-pointer"
              >
                <option value="">Semua Lokasi</option>
                <option v-for="loc in availableLocations" :key="loc" :value="loc">
                  {{ loc }}
                </option>
              </select>
            </div>
          </div>

          <!-- Filter Actions -->
          <div class="flex items-center justify-between mt-6 pt-6 border-t border-border-subtle">
            <p class="text-caption text-text-secondary">
              Menampilkan <span class="font-semibold text-accent-primary">{{ filteredWisatas.length }}</span> dari {{ totalDestinations }} destinasi
            </p>
            <button
              v-if="searchQuery || selectedCategory || selectedLocation"
              @click="resetFilters"
              class="text-caption font-medium text-accent-primary hover:text-accent-secondary transition-colors flex items-center gap-2"
            >
              <Icon name="mdi:refresh" class="w-4 h-4" />
              Reset Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-24">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-accent-primary border-t-transparent"></div>
        <p class="text-body-desktop text-text-secondary mt-4">Memuat destinasi...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-24">
        <Icon name="mdi:alert-circle" class="w-16 h-16 text-red-400 mx-auto mb-4" />
        <p class="text-body-desktop text-red-400 mb-2">Terjadi kesalahan saat mengambil data.</p>
        <p class="text-caption text-text-secondary">{{ error.message }}</p>
      </div>

      <!-- Destinations Grid -->
      <div
        v-else-if="filteredWisatas && filteredWisatas.length > 0"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
      >
        <div
          v-for="wisata in filteredWisatas"
          :key="wisata.id_wisata"
          class="destination-card group"
        >
          <NuxtLink
            :to="`/wisata/${wisata.id_wisata}`"
            class="block h-full bg-bg-surface border-2 border-border-subtle rounded-2xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:scale-[1.03] hover:border-accent-primary"
          >
            <!-- Image -->
            <div class="relative h-64 overflow-hidden bg-bg-primary">
              <img
                :src="wisata.gambar_url"
                :alt="wisata.nama_wisata"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                loading="lazy"
              />
              <!-- Category Badge -->
              <div class="absolute top-4 left-4 bg-accent-primary text-gray-900 px-4 py-2 rounded-full text-caption font-bold shadow-lg border-2 border-white/20">
                {{ wisata.kategori }}
              </div>
              <!-- Rating Badge -->
              <div class="absolute top-4 right-4 bg-white dark:bg-gray-900 px-3 py-1 rounded-full text-caption font-semibold flex items-center gap-1 shadow-lg border-2 border-white/20 dark:border-gray-700">
                <Icon name="mdi:star" class="w-4 h-4 text-accent-primary" />
                <span class="text-gray-900 dark:text-white">{{ wisata.rating }}</span>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6">
              <h3 class="text-h3-mobile md:text-h3-desktop font-heading font-semibold mb-3 text-text-primary line-clamp-2 group-hover:text-accent-primary transition-colors">
                {{ wisata.nama_wisata }}
              </h3>

              <p class="text-body-mobile text-text-secondary mb-4 line-clamp-3">
                {{ wisata.deskripsi }}
              </p>

              <!-- Location -->
              <div class="flex items-center gap-2 text-caption text-text-secondary">
                <Icon name="mdi:map-marker" class="w-5 h-5 text-accent-primary" />
                <span>{{ wisata.lokasi }}</span>
              </div>
            </div>
          </NuxtLink>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-24">
        <Icon name="mdi:beach" class="w-24 h-24 text-text-secondary mx-auto mb-6 opacity-50" />
        <h3 class="text-h3-desktop font-heading font-bold mb-4 text-text-primary">Destinasi Tidak Ditemukan</h3>
        <p class="text-body-desktop text-text-secondary mb-8">
          Tidak ada destinasi yang sesuai dengan filter Anda. Coba ubah kriteria pencarian.
        </p>
        <button
          @click="resetFilters"
          class="inline-block bg-accent-primary text-bg-primary font-heading font-semibold text-button py-3 px-8 rounded-full hover:scale-105 transition-transform duration-300"
        >
          Reset Filter
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Wisata } from "~/types/wisata";

// SEO
useHead({
  title: "Semua Destinasi - Wisata Bahari Indonesia",
});

// Composables
const { getWisatas } = useWisata();
const { $gsap } = useNuxtApp();
const route = useRoute();

// State
const searchQuery = ref("");
const selectedCategory = ref("");
const selectedLocation = ref("");

// Initialize from query params
onMounted(() => {
  if (route.query.kategori) {
    selectedCategory.value = route.query.kategori as string;
  }
  if (route.query.lokasi) {
    selectedLocation.value = route.query.lokasi as string;
  }
  if (route.query.search) {
    searchQuery.value = route.query.search as string;
  }
});

// Fetch data
const {
  data: wisatas,
  pending: loading,
  error,
} = await useAsyncData("allWisatas", () => getWisatas(), { default: () => [] });

// Computed
const totalDestinations = computed(() => wisatas.value?.length || 0);

const availableCategories = computed(() => {
  if (!wisatas.value) return [];
  const cats = new Set(wisatas.value.map((w: Wisata) => w.kategori));
  return Array.from(cats).sort();
});

const availableLocations = computed(() => {
  if (!wisatas.value) return [];
  const locs = new Set(wisatas.value.map((w: Wisata) => w.lokasi));
  return Array.from(locs).sort();
});

const filteredWisatas = computed(() => {
  if (!wisatas.value) return [];

  let filtered = wisatas.value;

  // Filter by search query
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    filtered = filtered.filter((w: Wisata) =>
      w.nama_wisata.toLowerCase().includes(query) ||
      w.lokasi.toLowerCase().includes(query) ||
      w.kategori.toLowerCase().includes(query) ||
      w.deskripsi.toLowerCase().includes(query)
    );
  }

  // Filter by category
  if (selectedCategory.value) {
    filtered = filtered.filter((w: Wisata) => w.kategori === selectedCategory.value);
  }

  // Filter by location
  if (selectedLocation.value) {
    filtered = filtered.filter((w: Wisata) => w.lokasi === selectedLocation.value);
  }

  return filtered;
});

// Methods
const resetFilters = () => {
  searchQuery.value = "";
  selectedCategory.value = "";
  selectedLocation.value = "";
};

// Animations
onMounted(() => {
  nextTick(() => {
    if (process.client && wisatas.value && wisatas.value.length > 0) {
      $gsap.from(".destination-card", {
        opacity: 0,
        y: 40,
        duration: 0.6,
        ease: "power2.out",
        stagger: 0.1,
      });
    }
  });
});

// Re-animate when filters change
watch(filteredWisatas, () => {
  nextTick(() => {
    if (process.client && filteredWisatas.value && filteredWisatas.value.length > 0) {
      $gsap.from(".destination-card", {
        opacity: 0,
        y: 40,
        duration: 0.6,
        ease: "power2.out",
        stagger: 0.1,
      });
    }
  });
});
</script>

<style scoped>
/* Removed opacity: 0 - GSAP animation will handle initial state */
</style>
