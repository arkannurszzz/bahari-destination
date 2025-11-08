<template>
  <div class="min-h-screen bg-bg-primary transition-colors duration-300">
    <!-- Main content -->
    <NuxtLayout>
      <NuxtPage />
    </NuxtLayout>
  </div>
</template>

<script setup>
// Set page metadata
useHead({
  htmlAttrs: {
    lang: 'id'
  },
  meta: [
    { name: 'viewport', content: 'width=device-width, initial-scale=1' }
  ],
  script: [
    {
      innerHTML: `
        (function() {
          try {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
              document.documentElement.classList.add('dark');
            } else {
              document.documentElement.classList.remove('dark');
            }
          } catch (e) {
            // Failsafe in case of unexpected errors
          }
        })();
      `,
      tagPosition: 'head'
    }
  ]
})
</script>