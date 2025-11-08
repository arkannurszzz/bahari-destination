<template>
  <section class="relative min-h-screen flex flex-col justify-center items-center text-center px-6 pt-20 overflow-hidden">
    <!-- Hero Background with Overlay -->
    <div class="absolute inset-0 z-0">
      <img
        src="https://picsum.photos/seed/hero-ocean/1920/1080"
        alt="Ocean Background"
        class="w-full h-full object-cover brightness-75"
      />
      <!-- Fixed overlay: Always dark for good text contrast -->
      <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/60"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-container mx-auto">
      <!-- Headline with GSAP animation - Always white text on dark hero -->
      <AnimatedHeading
        class="text-h1-mobile md:text-h1-desktop font-heading font-bold mb-6 text-white drop-shadow-2xl"
      >
        Jelajahi Surga<br>Bahari Indonesia
      </AnimatedHeading>

      <!-- Subheading - Always white/light text on dark hero -->
      <p class="text-white/90 text-body-mobile md:text-body-desktop max-w-3xl mx-auto mb-12 drop-shadow-xl">
        Temukan pantai-pantai eksotis, terumbu karang yang menakjubkan, dan pulau-pulau tersembunyi
        di seluruh nusantara. Petualangan menuju lautan biru menanti Anda.
      </p>

      <!-- Search Bar - Better contrast -->
      <div class="max-w-2xl mx-auto mb-8">
        <div class="relative">
          <input
            :value="modelValue"
            @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
            type="text"
            placeholder="Cari destinasi, lokasi, atau kategori..."
            class="w-full p-5 pr-14 rounded-full bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 border-2 border-white/20 dark:border-gray-700 focus:border-accent-primary focus:ring-4 focus:ring-accent-primary focus:ring-opacity-30 transition-all duration-300 text-body-mobile shadow-2xl backdrop-blur-md"
          />
          <Icon name="mdi:magnify" class="absolute right-5 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-400 dark:text-gray-500" />
        </div>
      </div>

      <!-- CTA Buttons - High contrast -->
      <div class="flex flex-wrap gap-4 justify-center mb-16">
        <a
          href="#destinations"
          class="inline-block bg-accent-primary text-gray-900 font-heading font-bold text-button py-4 px-10 rounded-full transform transition-all duration-300 ease-out hover:scale-105 hover:shadow-2xl hover:bg-yellow-400"
        >
          Jelajahi Destinasi
        </a>
        <NuxtLink
          to="/destinasi"
          class="inline-block bg-white/10 backdrop-blur-md border-2 border-white text-white font-heading font-bold text-button py-4 px-10 rounded-full transform transition-all duration-300 ease-out hover:bg-white hover:text-gray-900 hover:scale-105"
        >
          Lihat Semua
        </NuxtLink>
      </div>

      <!-- Scroll indicator -->
      <div class="mt-8 animate-bounce">
        <Icon name="mdi:chevron-down" class="w-8 h-8 text-accent-primary" />
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import AnimatedHeading from "~/components/ui/AnimatedHeading.vue";

defineProps<{
  modelValue: string
}>();

defineEmits<{
  (e: 'update:modelValue', value: string): void
}>();
</script>
