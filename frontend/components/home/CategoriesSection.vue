<template>
  <section class="py-24 px-6">
    <div class="max-w-container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-h2-mobile md:text-h2-desktop font-heading font-semibold mb-4 text-text-primary">
          Jelajahi Berdasarkan Kategori
        </h2>
        <p class="text-body-mobile md:text-body-desktop text-text-secondary max-w-2xl mx-auto">
          Temukan pengalaman bahari yang sesuai dengan minat Anda
        </p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
        <div
          v-for="category in categories"
          :key="category.name"
          class="category-card group cursor-pointer"
          @click="$emit('filterByCategory', category.name)"
        >
          <div class="relative h-48 rounded-2xl overflow-hidden bg-bg-surface border-2 border-border-subtle group-hover:border-accent-primary transition-all duration-300">
            <img
              :src="category.image"
              :alt="category.name"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4">
              <h3 class="text-body-bold-mobile md:text-body-bold-desktop font-heading font-semibold text-white text-center">
                {{ category.name }}
              </h3>
              <p class="text-caption text-gray-200 text-center mt-1">{{ category.count }} destinasi</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
interface Category {
  name: string
  count: number
  image: string
}

defineProps<{
  categories: Category[]
}>();

defineEmits<{
  (e: 'filterByCategory', category: string): void
}>();
</script>

<style scoped>
/* Removed opacity: 0 - GSAP animation will handle initial state */
</style>
