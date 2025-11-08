<template>
  <h1 ref="headingRef" class="text-4xl md:text-6xl font-heading text-textPrimary">
    <slot></slot>
  </h1>
</template>

<script setup>
import { ref, onMounted } from 'vue';
// Impor SplitText secara langsung untuk digunakan
import { SplitText } from 'gsap/SplitText';

const { $gsap, $ScrollTrigger } = useNuxtApp();
const headingRef = ref(null);

onMounted(() => {
  // Pastikan elemen ada
  if (!headingRef.value) return;

  // Buat instance SplitText, bagi berdasarkan karakter
  const split = new SplitText(headingRef.value, {
    type: "chars, words" // [4]
  });

  // Animasikan karakter-karakter tersebut
  $gsap.from(split.chars, { // [4] Target array.chars
    // ScrollTrigger akan memulai animasi saat elemen masuk ke viewport
    scrollTrigger: {
      trigger: headingRef.value,
      start: "top 80%", // Mulai saat bagian atas trigger berada di 80% dari atas viewport
      toggleActions: "play none none none" // Hanya mainkan sekali saat masuk
    },

    // Animasi
    opacity: 0,
    y: 50, // Mulai 50px di bawah
    stagger: 0.05, // [22] Beri jeda 0.05 detik antar setiap karakter (efek mengetik)
    duration: 1,
    ease: 'power2.out'
  });
});
</script>