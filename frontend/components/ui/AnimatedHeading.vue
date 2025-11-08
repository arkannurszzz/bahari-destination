<template>
  <div ref="headingRef" class="overflow-hidden">
    <slot></slot>
  </div>
</template>

<script setup>
/**
 * AnimatedHeading Component
 * Implements "Masked Lines Reveal" animation
 * As per README guideline Section VI.A
 *
 * Animation technique:
 * 1. SplitText splits text into lines
 * 2. Each line is wrapped in a mask (overflow: hidden)
 * 3. Lines slide up from y: 100% to y: 0
 * 4. Staggered timing creates sequential reveal effect
 */

import { ref, onMounted } from 'vue';

const { $gsap, $SplitText, $ScrollTrigger } = useNuxtApp();
const headingRef = ref(null);

onMounted(() => {
  if (!$SplitText || !headingRef.value) return;

  // Split text into lines with automatic masking
  const split = new $SplitText(headingRef.value, {
    type: "lines",
    linesClass: "split-line"
  });

  // Wrap each line in a mask container
  split.lines.forEach(line => {
    const wrapper = document.createElement('div');
    wrapper.style.overflow = 'hidden';
    line.parentNode.insertBefore(wrapper, line);
    wrapper.appendChild(line);
  });

  // Animate: Lines slide up from below the mask
  $gsap.from(split.lines, {
    y: "100%",           // Start 100% below (hidden by mask)
    duration: 1,         // 1 second per line
    ease: "power4.out",  // Smooth, professional easing
    stagger: 0.1,        // Each line starts 0.1s after previous
    scrollTrigger: {
      trigger: headingRef.value,
      start: "top 80%",  // Trigger when element is 80% in view
      toggleActions: "play none none none"  // Play once on scroll in
    }
  });
});
</script>

<style scoped>
.split-line {
  display: inline-block;
  will-change: transform;
}
</style>
