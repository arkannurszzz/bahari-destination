<template>
  <div ref="revealContainer" class="overflow-hidden">
    <img
      ref="imageRef"
      :src="src"
      alt="Wisata Bahari"
      class="w-full h-full object-cover"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

// Terima 'src' gambar sebagai prop
defineProps({
  src: {
    type: String,
    required: true
  }
});

const { $gsap, $ScrollTrigger } = useNuxtApp();
const revealContainer = ref(null);
const imageRef = ref(null);

onMounted(() => {
  // Buat timeline GSAP yang terkait dengan ScrollTrigger
  const tl = $gsap.timeline({
    scrollTrigger: {
      trigger: revealContainer.value,
      start: "top 90%",
      toggleActions: "play none none none" // [23]
    }
  });

  // Animasi 1: "Topeng" (container)
  // Ini adalah adaptasi dari.[23] Kita animasikan clip-path untuk efek yang lebih modern.
  // Mulai dari 'inset(0% 100% 0% 0%)' (tersembunyi di kanan)
  // Berakhir di 'inset(0% 0% 0% 0%)' (terlihat penuh)
  tl.from(revealContainer.value, {
    clipPath: 'inset(0% 100% 0% 0%)', // Efek menyeka dari kiri ke kanan
    duration: 1.5,
    ease: 'power3.out'
  });

  // Animasi 2: Gambar di dalam
  // Animasikan gambar agar sedikit "zoom out" dan "pan" saat terungkap.
  // Ini ditambahkan ke timeline yang sama tetapi dimulai sedikit lebih awal (delay negatif).
  tl.from(imageRef.value, {
    scale: 1.3, // [23] Mulai dari skala 1.3
    xPercent: 20, // [23] Sedikit bergeser dari kanan
    duration: 1.7, // Sedikit lebih lama dari topengnya
    ease: 'power3.out'
  }, "-=1.4"); // Mulai animasi ini 1.4 detik *sebelum* animasi sebelumnya selesai

});
</script>