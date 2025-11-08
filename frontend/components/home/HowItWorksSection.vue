<template>
  <section class="py-24 px-6">
    <div class="max-w-container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-h2-mobile md:text-h2-desktop font-heading font-semibold mb-4 text-text-primary">
          Cara Menjelajah
        </h2>
        <p class="text-body-mobile md:text-body-desktop text-text-secondary max-w-2xl mx-auto">
          Temukan destinasi impian Anda dalam 3 langkah mudah
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <div class="text-center step-item">
          <div class="w-20 h-20 bg-accent-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
            <Icon name="mdi:magnify" class="w-10 h-10 text-accent-primary" />
          </div>
          <h3 class="text-h3-mobile md:text-h3-desktop font-heading font-semibold mb-3 text-text-primary">Cari Destinasi</h3>
          <p class="text-body-mobile text-text-secondary">
            Gunakan search bar atau filter berdasarkan kategori dan lokasi untuk menemukan destinasi yang sesuai
          </p>
        </div>

        <div class="text-center step-item">
          <div class="w-20 h-20 bg-accent-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
            <Icon name="mdi:eye" class="w-10 h-10 text-accent-primary" />
          </div>
          <h3 class="text-h3-mobile md:text-h3-desktop font-heading font-semibold mb-3 text-text-primary">Eksplorasi Detail</h3>
          <p class="text-body-mobile text-text-secondary">
            Pelajari informasi lengkap tentang destinasi, termasuk lokasi, rating, dan deskripsi mendetail
          </p>
        </div>

        <div class="text-center step-item">
          <div class="w-20 h-20 bg-accent-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
            <Icon name="mdi:ship-wheel" class="w-10 h-10 text-accent-primary" />
          </div>
          <h3 class="text-h3-mobile md:text-h3-desktop font-heading font-semibold mb-3 text-text-primary">Mulai Petualangan</h3>
          <p class="text-body-mobile text-text-secondary">
            Rencanakan perjalanan Anda dan nikmati pengalaman wisata bahari yang tak terlupakan
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* Removed opacity: 0 - GSAP animation will handle initial state */
</style>
