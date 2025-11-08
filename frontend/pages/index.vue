<template>
  <div>
    <!-- Hero Section with Search -->
    <HeroSection v-model="searchQuery" />

    <!-- Statistics Section -->
    <StatsSection
      :total-destinations="wisatas?.length || 0"
      :unique-categories="uniqueCategories"
    />

    <!-- Categories Section -->
    <CategoriesSection
      :categories="categories"
      @filter-by-category="filterByCategory"
    />

    <!-- Featured Destinations (Bento Grid) -->
    <FeaturedDestinations
      :wisatas="displayedWisatas"
      :loading="loading"
      :error="error"
    />

    <!-- How It Works Section -->
    <HowItWorksSection />

    <!-- CTA Banner -->
    <CTABanner />
  </div>
</template>

<script setup lang="ts">
import type { Wisata } from "~/types/wisata";
import HeroSection from "~/components/home/HeroSection.vue";
import StatsSection from "~/components/home/StatsSection.vue";
import CategoriesSection from "~/components/home/CategoriesSection.vue";
import FeaturedDestinations from "~/components/home/FeaturedDestinations.vue";
import HowItWorksSection from "~/components/home/HowItWorksSection.vue";
import CTABanner from "~/components/home/CTABanner.vue";

// SEO
useHead({
  title: "Beranda - Wisata Bahari Indonesia",
});

// Composables
const { getWisatas } = useWisata();
const { $gsap } = useNuxtApp();
const router = useRouter();

// State
const searchQuery = ref("");
const selectedCategory = ref("");

// Fetch initial data
const {
  data: wisatas,
  pending: loading,
  error,
} = await useAsyncData("wisataList", () => getWisatas(), { default: () => [] });

// Computed
const displayedWisatas = computed(() => {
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

  // Return top 6 for homepage
  return filtered.slice(0, 6);
});

const uniqueCategories = computed(() => {
  if (!wisatas.value) return 0;
  const cats = new Set(wisatas.value.map((w: Wisata) => w.kategori));
  return cats.size;
});

const categories = computed(() => {
  if (!wisatas.value) return [];

  const categoryMap = new Map();
  const categoryImages = {
    'Diving': 'https://picsum.photos/seed/diving/400/300',
    'Pantai': 'https://picsum.photos/seed/beach/400/300',
    'Pulau': 'https://picsum.photos/seed/island/400/300',
    'Snorkeling': 'https://picsum.photos/seed/snorkel/400/300',
    'Taman Laut': 'https://picsum.photos/seed/marine/400/300',
    'Restoran Seafood': 'https://picsum.photos/seed/seafood/400/300',
    'Cafe': 'https://picsum.photos/seed/cafe/400/300',
    'Wisata Alam': 'https://picsum.photos/seed/nature/400/300',
    'Wisata Sejarah Maritim': 'https://picsum.photos/seed/history/400/300',
    'Surfing': 'https://picsum.photos/seed/surf/400/300',
    'Island Hopping': 'https://picsum.photos/seed/hopping/400/300',
  };

  wisatas.value.forEach((w: Wisata) => {
    if (categoryMap.has(w.kategori)) {
      categoryMap.set(w.kategori, categoryMap.get(w.kategori) + 1);
    } else {
      categoryMap.set(w.kategori, 1);
    }
  });

  return Array.from(categoryMap.entries())
    .map(([name, count]) => ({
      name,
      count,
      image: categoryImages[name as keyof typeof categoryImages] || 'https://picsum.photos/seed/default/400/300'
    }))
    .sort((a, b) => b.count - a.count);
});

// Methods
const filterByCategory = (category: string) => {
  router.push({
    path: '/destinasi',
    query: { kategori: category }
  });
};

/**
 * GSAP Animations
 */
onMounted(() => {
  nextTick(() => {
    if (process.client) {
      // Bento Grid animation
      if (wisatas.value && wisatas.value.length > 0) {
        $gsap.from(".bento-item", {
          opacity: 0,
          y: 50,
          duration: 0.8,
          ease: "power2.out",
          stagger: 0.15,
          scrollTrigger: {
            trigger: "#destinations",
            start: "top 80%",
            toggleActions: "play none none none"
          }
        });
      }

      // Stats animation
      $gsap.from(".stats-item", {
        opacity: 0,
        y: 30,
        duration: 0.6,
        ease: "power2.out",
        stagger: 0.1,
        scrollTrigger: {
          trigger: ".stats-item",
          start: "top 85%",
          toggleActions: "play none none none"
        }
      });

      // Category cards animation
      $gsap.from(".category-card", {
        opacity: 0,
        scale: 0.9,
        duration: 0.5,
        ease: "back.out(1.7)",
        stagger: 0.08,
        scrollTrigger: {
          trigger: ".category-card",
          start: "top 85%",
          toggleActions: "play none none none"
        }
      });

      // Steps animation
      $gsap.from(".step-item", {
        opacity: 0,
        y: 40,
        duration: 0.7,
        ease: "power2.out",
        stagger: 0.2,
        scrollTrigger: {
          trigger: ".step-item",
          start: "top 85%",
          toggleActions: "play none none none"
        }
      });
    }
  });
});

// Re-animate when data changes
watch(wisatas, () => {
  nextTick(() => {
    if (process.client && wisatas.value && wisatas.value.length > 0) {
      $gsap.from(".bento-item", {
        opacity: 0,
        y: 50,
        duration: 0.8,
        ease: "power2.out",
        stagger: 0.15,
      });
    }
  });
});
</script>
