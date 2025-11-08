<template>
  <div>
    <div v-if="pending" class="fixed inset-0 flex items-center justify-center bg-bg-primary z-50">
      <p class="text-body-desktop text-text-secondary animate-pulse">Memuat Destinasi...</p>
    </div>

    <div v-else-if="error || !wisata" class="min-h-screen flex items-center justify-center text-center px-6">
      <div>
        <h2 class="text-h2-desktop font-heading font-semibold mb-4 text-text-primary">Tidak Ditemukan</h2>
        <p class="text-body-desktop text-text-secondary mb-8">Destinasi ini tidak dapat dimuat.</p>
        <NuxtLink to="/" class="inline-block bg-accent-primary text-accent-text font-heading font-medium text-button py-4 px-10 rounded-lg transition-all duration-300 ease-out hover:scale-105 hover:bg-accent-secondary">
          Kembali ke Beranda
        </NuxtLink>
      </div>
    </div>

    <div v-else class="text-text-primary">
      <!-- Hero -->
      <section class="h-screen relative">
        <div class="absolute inset-0 w-full h-full">
          <img :src="wisata.gambar_url" class="w-full h-full object-cover" alt="" />
        </div>
        <div class="absolute inset-0 bg-black/60"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
          <div class="max-w-4xl">
            <h1 class="text-h1-mobile md:text-h1-desktop font-heading font-bold text-white leading-tight" ref="heroTitle">{{ wisata.nama_wisata }}</h1>
            <p class="text-body-desktop md:text-h3-desktop text-white/90 mt-4" ref="heroSubtitle">{{ wisata.lokasi }}</p>
            <!-- Category Badge -->
            <div class="mt-6 inline-block bg-accent-primary/90 backdrop-blur-sm text-accent-text px-6 py-2 rounded-full text-button font-heading font-medium">
              {{ wisata.kategori }}
            </div>
          </div>
        </div>
      </section>

      <!-- Intro/About -->
      <section class="py-24 md:py-40 bg-bg-primary transition-colors duration-300">
        <div class="container mx-auto max-w-3xl px-6 text-center">
          <p class="text-body-desktop md:text-h3-desktop font-light leading-relaxed text-text-secondary" ref="descriptionText">
            {{ wisata.deskripsi }}
          </p>
        </div>
      </section>

      <!-- Rich Content Article -->
      <section v-if="wisata.content" class="py-24 bg-bg-primary transition-colors duration-300" ref="articleSection">
        <div class="container mx-auto max-w-4xl px-6">
          <!-- Article Heading Divider -->
          <div class="flex items-center gap-4 mb-12">
            <div class="h-1 w-12 bg-accent-primary rounded-full"></div>
            <h2 class="text-h3-mobile md:text-h3-desktop font-heading font-semibold text-text-secondary uppercase tracking-wider">Artikel Lengkap</h2>
            <div class="h-1 flex-1 bg-border-subtle rounded-full"></div>
          </div>

          <!-- Article Content -->
          <article
            class="article-content prose prose-lg md:prose-xl dark:prose-invert max-w-none
              prose-headings:font-heading
              prose-headings:text-text-primary
              prose-headings:tracking-tight

              prose-h2:text-3xl md:prose-h2:text-4xl
              prose-h2:font-bold
              prose-h2:mb-6
              prose-h2:mt-12
              prose-h2:pb-4
              prose-h2:border-b-2
              prose-h2:border-accent-primary/20

              prose-h3:text-xl md:prose-h3:text-2xl
              prose-h3:font-semibold
              prose-h3:mb-4
              prose-h3:mt-8
              prose-h3:text-accent-primary

              prose-p:text-text-secondary
              prose-p:leading-[1.8]
              prose-p:mb-6
              prose-p:text-base md:prose-p:text-lg

              prose-strong:text-text-primary
              prose-strong:font-semibold

              prose-em:text-text-primary
              prose-em:not-italic
              prose-em:font-medium

              prose-a:text-yellow-500
              prose-a:font-medium
              prose-a:no-underline
              prose-a:border-b-2
              prose-a:border-yellow-500/30
              hover:prose-a:text-yellow-400
              hover:prose-a:border-yellow-400
              prose-a:transition-all
              prose-a:duration-300

              prose-ul:my-8
              prose-ul:space-y-3
              prose-li:text-text-secondary
              prose-li:pl-2
              prose-li:leading-relaxed

              prose-img:rounded-2xl
              prose-img:shadow-2xl
              prose-img:my-10
              prose-img:w-full
              prose-img:border-4
              prose-img:border-bg-surface
              dark:prose-img:border-gray-800

              first-letter:text-5xl
              first-letter:font-bold
              first-letter:text-accent-primary
              first-letter:float-left
              first-letter:mr-3
              first-letter:leading-none
              first-letter:mt-1"
            v-html="wisata.content"
          ></article>
        </div>
      </section>

      <!-- Details Grid -->
      <section class="py-24 bg-bg-surface transition-colors duration-300">
        <div class="container mx-auto max-w-5xl px-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center" ref="detailsGrid">
            <div class="detail-item">
              <h3 class="text-body-mobile text-text-secondary mb-2">Rating</h3>
              <p class="text-h1-desktop font-heading font-bold text-accent-primary">{{ wisata.rating }}</p>
            </div>
            <div class="detail-item">
              <h3 class="text-body-mobile text-text-secondary mb-2">Category</h3>
              <p class="text-h3-desktop font-heading font-semibold text-text-primary">{{ wisata.kategori }}</p>
            </div>
            <div class="detail-item">
              <h3 class="text-body-mobile text-text-secondary mb-2">Location</h3>
              <p class="text-h3-desktop font-heading font-semibold text-text-primary">{{ wisata.lokasi }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Actions -->
      <section class="py-24 bg-bg-primary transition-colors duration-300">
        <div class="container mx-auto max-w-2xl px-6 text-center">
          <h2 class="text-h2-mobile md:text-h2-desktop font-heading font-semibold mb-8 text-text-primary">Kelola Destinasi</h2>
          <div class="flex flex-col md:flex-row items-center justify-center gap-6">
            <NuxtLink
              :to="`/edit/${wisata.id_wisata}`"
              class="inline-block bg-accent-primary text-accent-text font-heading font-medium text-button py-4 px-10 rounded-lg transition-all duration-300 ease-out hover:scale-105 hover:bg-accent-secondary"
            >
              Edit Destinasi
            </NuxtLink>
            <button
              @click="handleDelete"
              class="inline-block bg-red-600/20 border-2 border-red-600 text-red-600 dark:text-red-400 font-heading font-medium text-button py-4 px-10 rounded-lg transition-all duration-300 hover:bg-red-600 hover:text-white"
            >
              Hapus Destinasi
            </button>
          </div>
        </div>
      </section>

    </div>
  </div>
</template>

<script setup lang="ts">
import type { Wisata } from '~/types/wisata';

const route = useRoute();
const router = useRouter();
const { getWisata, deleteWisata: deleteWisataApi } = useWisata();
const { $gsap, $SplitText } = useNuxtApp();

const wisataId = route.params.id as string;

const { data: wisata, pending, error } = await useAsyncData<Wisata | null>(
  `wisata-detail-${wisataId}`,
  () => getWisata(wisataId),
  { default: () => null }
);

useHead({ title: computed(() => wisata.value?.nama_wisata || 'Destination Details') });

const heroTitle = ref(null);
const heroSubtitle = ref(null);
const descriptionText = ref(null);
const articleSection = ref(null);
const detailsGrid = ref(null);

const handleDelete = async () => {
  if (!wisata.value) return;
  if (confirm(`Apakah Anda yakin ingin menghapus "${wisata.value.nama_wisata}"?`)) {
    try {
      await deleteWisataApi(wisata.value.id_wisata);
      router.push('/');
    } catch (err) {
      alert('Gagal menghapus destinasi.');
    }
  }
};

onMounted(() => {
  if (process.client && !pending.value && wisata.value) {
    // Hero animations
    $gsap.from(heroTitle.value, { autoAlpha: 0, y: 50, duration: 1, ease: 'power3.out', delay: 0.2 });
    $gsap.from(heroSubtitle.value, { autoAlpha: 0, y: 30, duration: 1, ease: 'power3.out', delay: 0.5 });

    // Scrollytelling for description
    const split = new $SplitText(descriptionText.value, { type: 'words, lines' });
    $gsap.from(split.words, {
      scrollTrigger: {
        trigger: descriptionText.value,
        start: 'top 80%',
      },
      autoAlpha: 0,
      y: 20,
      stagger: 0.03,
      duration: 0.8,
      ease: 'power2.out'
    });

    // Rich content article animation
    if (articleSection.value) {
      $gsap.from(".article-content", {
        scrollTrigger: {
          trigger: articleSection.value,
          start: 'top 75%',
        },
        autoAlpha: 0,
        y: 40,
        duration: 1.2,
        ease: 'power3.out'
      });
    }

    // Staggered grid animation
    $gsap.from(".detail-item", {
      scrollTrigger: {
        trigger: detailsGrid.value,
        start: 'top 80%',
      },
      autoAlpha: 0,
      y: 50,
      stagger: 0.2,
      duration: 1,
      ease: 'power3.out'
    });
  }
});
</script>

<style scoped>
/* Custom list styling for rich content */
:deep(.article-content ul) {
  list-style: none;
  padding-left: 0;
}

:deep(.article-content ul li) {
  position: relative;
  padding-left: 2rem;
}

:deep(.article-content ul li::before) {
  content: '';
  position: absolute;
  left: 0;
  top: 0.65em;
  width: 8px;
  height: 8px;
  background: linear-gradient(135deg, #FFD60A 0%, #FFC107 100%);
  border-radius: 50%;
  box-shadow: 0 2px 4px rgba(255, 214, 10, 0.3);
}

/* Magazine-style drop cap */
:deep(.article-content > p:first-of-type::first-letter) {
  font-size: 4rem;
  line-height: 0.85;
  font-weight: 700;
  color: #FFD60A;
  float: left;
  margin-right: 0.75rem;
  margin-top: 0.25rem;
  font-family: var(--font-heading);
}

/* Better image captions if present */
:deep(.article-content img) {
  margin-left: auto;
  margin-right: auto;
  display: block;
}

/* Smooth scroll behavior for links */
:deep(.article-content a) {
  scroll-behavior: smooth;
}

/* Blockquote styling (if used in future) */
:deep(.article-content blockquote) {
  border-left: 4px solid #FFD60A;
  padding-left: 1.5rem;
  margin-left: 0;
  font-style: italic;
  color: var(--color-text-secondary);
}

/* Code blocks (if used in future) */
:deep(.article-content code) {
  background: rgba(255, 214, 10, 0.1);
  padding: 0.2em 0.4em;
  border-radius: 0.25rem;
  font-size: 0.9em;
}
</style>