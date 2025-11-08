<template>
  <section class="py-20 px-6 bg-bg-surface transition-colors duration-300">
    <div class="max-w-container mx-auto">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center stats-item">
          <div class="text-h1-mobile md:text-h1-desktop font-heading font-bold text-accent-primary mb-2">17.000+</div>
          <p class="text-body-mobile text-text-secondary">Pulau di Indonesia</p>
        </div>
        <div class="text-center stats-item">
          <div class="text-h1-mobile md:text-h1-desktop font-heading font-bold text-accent-primary mb-2">{{ totalDestinations }}</div>
          <p class="text-body-mobile text-text-secondary">Destinasi Terdaftar</p>
        </div>
        <div class="text-center stats-item">
          <div class="text-h1-mobile md:text-h1-desktop font-heading font-bold text-accent-primary mb-2">{{ uniqueCategories }}</div>
          <p class="text-body-mobile text-text-secondary">Kategori Wisata</p>
        </div>
        <div class="text-center stats-item">
          <div class="text-h1-mobile md:text-h1-desktop font-heading font-bold text-accent-primary mb-2">4.8</div>
          <p class="text-body-mobile text-text-secondary">Rating Rata-rata</p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
defineProps<{
  totalDestinations: number
  uniqueCategories: number
}>();
</script>

<style scoped>
/* Removed opacity: 0 - GSAP animation will handle initial state */
</style>
