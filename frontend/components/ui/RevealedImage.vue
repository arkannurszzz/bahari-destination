<template>
  <div ref="containerRef" class="overflow-hidden">
    <img ref="imageRef" :src="src" class="w-full h-full object-cover" />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({ 
  src: String 
});

const { $gsap } = useNuxtApp();
const containerRef = ref(null);
const imageRef = ref(null);

onMounted(() => {
  if (!containerRef.value || !imageRef.value) return;

  const tl = $gsap.timeline({
    scrollTrigger: {
      trigger: containerRef.value,
      start: "top 90%",
    }
  });

  // Animation 1: Reveal the mask (using clip-path)
  tl.from(containerRef.value, {
    clipPath: 'inset(0% 100% 0% 0%)', // Wipes from left to right
    duration: 1.2,
    ease: 'power4.out'
  });

  // Animation 2: Scale the image within the mask
  tl.from(imageRef.value, {
    scale: 1.3,
    xPercent: 10,
    duration: 1.2,
    ease: 'power4.out'
  }, "<"); // Starts at the same time as the mask animation
});
</script>
