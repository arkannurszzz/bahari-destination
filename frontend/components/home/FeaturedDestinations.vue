<template>
  <section id="destinations" class="py-24 px-6 bg-bg-surface transition-colors duration-300">
    <div class="max-w-container mx-auto">
      <!-- Section Heading -->
      <div class="text-center mb-16">
        <h2 class="text-h2-mobile md:text-h2-desktop font-heading font-semibold mb-4 text-text-primary">
          Destinasi Unggulan
        </h2>
        <p class="text-body-mobile md:text-body-desktop text-text-secondary max-w-2xl mx-auto">
          Jelajahi koleksi destinasi wisata bahari terbaik pilihan kami
        </p>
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

      <!-- Bento Grid Layout -->
      <div
        v-else-if="wisatas && wisatas.length > 0"
        class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-grid"
      >
        <template v-for="(wisata, index) in wisatas" :key="wisata?.id_wisata">
          <div
            v-if="wisata"
            class="bento-item group"
            :class="getBentoClass(index)"
          >
            <NuxtLink
              :to="`/wisata/${wisata.id_wisata}`"
              class="block h-full bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:scale-[1.02] hover:border-accent-primary shadow-lg"
            >
              <!-- Image Container -->
              <div class="relative h-64 md:h-80 overflow-hidden bg-gray-200 dark:bg-gray-700">
                <img
                  :src="wisata.gambar_url"
                  :alt="wisata.nama_wisata"
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                  loading="lazy"
                />
                <!-- Category Badge - Always high contrast -->
                <div class="absolute top-4 left-4 bg-accent-primary text-gray-900 px-4 py-2 rounded-full text-caption font-bold shadow-xl border-2 border-white/20">
                  {{ wisata.kategori }}
                </div>
                <!-- Rating Badge - Better visibility -->
                <div class="absolute top-4 right-4 bg-white dark:bg-gray-900 px-3 py-1 rounded-full text-caption font-semibold flex items-center gap-1 shadow-xl border-2 border-white/20 dark:border-gray-700">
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
        </template>
      </div>

      <!-- View All Button - High contrast -->
      <div v-if="wisatas && wisatas.length > 0" class="text-center mt-12">
        <NuxtLink
          to="/destinasi"
          class="inline-block bg-accent-primary text-gray-900 font-heading font-bold text-button py-4 px-10 rounded-full transform transition-all duration-300 ease-out hover:scale-105 hover:shadow-2xl hover:bg-yellow-400"
        >
          Lihat Semua Destinasi
        </NuxtLink>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-24">
        <Icon name="mdi:beach" class="w-24 h-24 text-text-secondary mx-auto mb-6 opacity-50" />
        <h3 class="text-h3-desktop font-heading font-bold mb-4 text-text-primary">Destinasi Tidak Ditemukan</h3>
        <p class="text-body-desktop text-text-secondary mb-8">
          Belum ada destinasi yang sesuai dengan pencarian Anda.
        </p>
        <NuxtLink
          to="/add"
          class="inline-block bg-accent-primary text-gray-900 font-heading font-bold text-button py-3 px-8 rounded-full hover:scale-105 hover:bg-yellow-400 transition-all duration-300 shadow-lg"
        >
          Tambah Destinasi Pertama
        </NuxtLink>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import type { Wisata } from "~/types/wisata";

interface Props {
  wisatas: Wisata[]
  loading: boolean
  error: any
}

defineProps<Props>();

/**
 * Bento Grid Layout Pattern
 */
const getBentoClass = (index: number): string => {
  const patterns = [
    'md:col-span-8',
    'md:col-span-4',
    'md:col-span-6',
    'md:col-span-6',
    'md:col-span-4',
    'md:col-span-8',
  ];
  return patterns[index % 6];
};
</script>

<style scoped>
/* Removed opacity: 0 - GSAP animation will handle initial state */
</style>
