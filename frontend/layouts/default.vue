<template>
  <div
    class="bg-bg-primary text-text-primary font-sans min-h-screen antialiased transition-colors duration-300"
  >
    <!-- Navigation (Sticky Header as per guideline) -->
    <nav
      class="sticky top-0 left-0 right-0 z-50 bg-bg-primary/95 backdrop-blur-md border-b border-border-subtle transition-colors duration-300 shadow-sm"
    >
      <div class="max-w-container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
          <!-- Logo -->
          <NuxtLink
            to="/"
            class="font-heading font-bold text-2xl text-text-primary hover:text-accent-primary transition-colors duration-300 flex items-center gap-2"
          >
            BAHARI
          </NuxtLink>

          <!-- Desktop Navigation Menu -->
          <div class="hidden md:flex items-center space-x-8">
            <NuxtLink
              to="/"
              class="text-text-secondary hover:text-text-primary transition-colors duration-300 text-body-desktop font-medium"
            >
              Beranda
            </NuxtLink>
            <NuxtLink
              to="/destinasi"
              class="text-text-secondary hover:text-text-primary transition-colors duration-300 text-body-desktop font-medium"
            >
              Destinasi
            </NuxtLink>
            <NuxtLink
              to="/add"
              class="bg-accent-primary text-gray-900 px-4 py-2 rounded-lg hover:bg-accent-secondary transition-all duration-300 font-medium"
            >
              + Tambah Destinasi
            </NuxtLink>

            <!-- Dark/Light Mode Toggle (Desktop) -->
            <ClientOnly>
              <button
                @click="toggleTheme"
                class="p-2 rounded-lg bg-bg-surface hover:bg-accent-secondary transition-all duration-300 border border-border-subtle"
                :aria-label="
                  colorMode === 'light'
                    ? 'Ganti ke mode gelap'
                    : 'Ganti ke mode terang'
                "
              >
                <Icon
                  v-if="colorMode === 'light'"
                  name="mdi:weather-night"
                  class="w-5 h-5 text-text-primary"
                />
                <Icon
                  v-else
                  name="mdi:weather-sunny"
                  class="w-5 h-5 text-accent-primary"
                />
              </button>
            </ClientOnly>
          </div>

          <!-- Mobile Menu Button & Theme Toggle -->
          <div class="flex md:hidden items-center gap-4">
            <!-- Dark/Light Mode Toggle (Mobile) -->
            <ClientOnly>
              <button
                @click="toggleTheme"
                class="p-2 rounded-lg bg-bg-surface hover:bg-accent-secondary transition-all duration-300 border border-border-subtle flex justify-center items-center"
                :aria-label="
                  colorMode === 'light'
                    ? 'Ganti ke mode gelap'
                    : 'Ganti ke mode terang'
                "
              >
                <Icon
                  v-if="colorMode === 'light'"
                  name="mdi:weather-night"
                  class="w-6 h-6 text-text-primary"
                />
                <Icon
                  v-else
                  name="mdi:weather-sunny"
                  class="w-6 h-6 text-accent-primary"
                />
              </button>
            </ClientOnly>

            <!-- Hamburger Button -->
            <button
              @click="toggleMobileMenu"
              class="p-2 rounded-lg bg-bg-surface hover:bg-accent-secondary transition-all duration-300 border border-border-subtle flex justify-center items-center"
              :aria-label="mobileMenuOpen ? 'Tutup menu' : 'Buka menu'"
            >
              <Icon
                :name="mobileMenuOpen ? 'mdi:close' : 'mdi:menu'"
                class="w-6 h-6 text-text-primary"
              />
            </button>
          </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <Transition
          enter-active-class="transition duration-300 ease-out"
          enter-from-class="opacity-0 -translate-y-4"
          enter-to-class="opacity-100 translate-y-0"
          leave-active-class="transition duration-200 ease-in"
          leave-from-class="opacity-100 translate-y-0"
          leave-to-class="opacity-0 -translate-y-4"
        >
          <div
            v-if="mobileMenuOpen"
            class="md:hidden mt-4 py-4 border-t border-border-subtle"
          >
            <div class="flex flex-col space-y-4">
              <NuxtLink
                to="/"
                @click="closeMobileMenu"
                class="text-text-secondary hover:text-text-primary transition-colors duration-300 text-body-mobile font-medium px-4 py-2 rounded-lg hover:bg-bg-surface"
              >
                Beranda
              </NuxtLink>
              <NuxtLink
                to="/destinasi"
                @click="closeMobileMenu"
                class="text-text-secondary hover:text-text-primary transition-colors duration-300 text-body-mobile font-medium px-4 py-2 rounded-lg hover:bg-bg-surface"
              >
                Destinasi
              </NuxtLink>
              <NuxtLink
                to="/add"
                @click="closeMobileMenu"
                class="bg-accent-primary text-gray-900 px-4 py-3 rounded-lg hover:bg-accent-secondary transition-all duration-300 font-medium text-center"
              >
                + Tambah Destinasi
              </NuxtLink>
            </div>
          </div>
        </Transition>
      </div>
    </nav>

    <!-- Main Content -->
    <main>
      <transition
        name="page-fade"
        mode="out-in"
        @enter="onEnter"
        @leave="onLeave"
      >
        <slot />
      </transition>
    </main>

    <!-- Footer (Enhanced as per guideline Section V.5) -->
    <footer
      class="py-12 mt-24 border-t border-border-subtle bg-bg-surface transition-colors duration-300"
    >
      <div class="max-w-container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <!-- Brand Section -->
          <div>
            <h3
              class="font-heading font-bold text-h3-mobile md:text-h3-desktop mb-4"
            >
              BAHARI
            </h3>
            <p class="text-text-secondary text-body-mobile">
              Temukan destinasi wisata bahari paling menakjubkan di seluruh
              kepulauan Indonesia.
            </p>
          </div>

          <!-- Navigation Links -->
          <div>
            <h4
              class="font-heading font-semibold text-body-bold-mobile md:text-body-bold-desktop mb-4"
            >
              Navigasi
            </h4>
            <ul class="space-y-2">
              <li>
                <NuxtLink
                  to="/"
                  class="text-text-secondary hover:text-accent-primary transition-colors duration-300"
                >
                  Beranda
                </NuxtLink>
              </li>
              <li>
                <NuxtLink
                  to="/destinasi"
                  class="text-text-secondary hover:text-accent-primary transition-colors duration-300"
                >
                  Destinasi
                </NuxtLink>
              </li>
              <li>
                <NuxtLink
                  to="/add"
                  class="text-text-secondary hover:text-accent-primary transition-colors duration-300"
                >
                  Tambah Destinasi
                </NuxtLink>
              </li>
            </ul>
          </div>

          <!-- Contact Info -->
          <div>
            <h4
              class="font-heading font-semibold text-body-bold-mobile md:text-body-bold-desktop mb-4"
            >
              Kontak
            </h4>
            <p class="text-text-secondary text-body-mobile">
              Email: info@wisatabahari.id<br />
              Telepon: +62 123 4567 890
            </p>
          </div>
        </div>

        <!-- Copyright -->
        <div class="text-center pt-8 border-t border-border-subtle">
          <p class="text-text-secondary text-caption">
            &copy; 2025 Wisata Bahari Indonesia. Hak Cipta Dilindungi.
          </p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
const { $gsap } = useNuxtApp();
const { colorMode, toggleTheme, initTheme } = useTheme();

// Mobile menu state
const mobileMenuOpen = ref(false);

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value;
};

const closeMobileMenu = () => {
  mobileMenuOpen.value = false;
};

// Close mobile menu when route changes
const route = useRoute();
watch(
  () => route.path,
  () => {
    closeMobileMenu();
  }
);

// Initialize theme on mount
onMounted(() => {
  initTheme();
});

// Page transition hooks (GSAP-based as per guideline Section VI.D)
const onLeave = (el, done) => {
  $gsap.to(el, {
    opacity: 0,
    duration: 0.3,
    ease: "power2.in",
    onComplete: done,
  });
};

const onEnter = (el, done) => {
  $gsap.fromTo(
    el,
    { opacity: 0 },
    {
      opacity: 1,
      duration: 0.3,
      ease: "power2.out",
      onComplete: done,
    }
  );
};

// SEO Meta
useHead({
  titleTemplate: "%s - Wisata Bahari Indonesia",
  bodyAttrs: {
    class: "bg-bg-primary",
  },
});
</script>

<style>
/* GSAP-powered page transition */
.page-fade-enter-active,
.page-fade-leave-active {
  transition: opacity 0.3s ease;
}
.page-fade-enter-from,
.page-fade-leave-to {
  opacity: 0;
}
</style>
