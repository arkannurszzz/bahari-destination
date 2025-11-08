/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./components/**/*.{js,vue,ts}",
    "./layouts/**/*.vue",
    "./pages/**/*.vue",
    "./plugins/**/*.{js,ts}",
    "./nuxt.config.{js,ts}",
    "./app.vue"
  ],
  darkMode: 'class', // Enable class-based dark mode
  theme: {
    extend: {
      fontFamily: {
        // Updated to Poppins + IBM Plex Sans as per guideline
        'sans': ['IBM Plex Sans', 'system-ui', 'sans-serif'],
        'heading': ['Poppins', 'sans-serif'],
      },
      // Design Token System: Greyscale + Yellow (Dual Light/Dark Mode)
      colors: {
        // Background colors
        'bg-primary': 'var(--color-bg-primary)',
        'bg-surface': 'var(--color-bg-surface)',

        // Text colors
        'text-primary': 'var(--color-text-primary)',
        'text-secondary': 'var(--color-text-secondary)',

        // Border colors
        'border-subtle': 'var(--color-border-subtle)',

        // Accent colors (Dynamic Yellow)
        'accent-primary': 'var(--color-accent-primary)',
        'accent-secondary': 'var(--color-accent-secondary)',
        'accent-text': 'var(--color-accent-text)',
      },
      // Typography Scale (Desktop/Mobile responsive with rem)
      fontSize: {
        // H1 (Hero Heading)
        'h1-desktop': ['4.5rem', { lineHeight: '1.1', fontWeight: '700' }], // 72px
        'h1-mobile': ['2.5rem', { lineHeight: '1.1', fontWeight: '700' }],   // 40px

        // H2 (Section Heading)
        'h2-desktop': ['3rem', { lineHeight: '1.2', fontWeight: '600' }],    // 48px
        'h2-mobile': ['2rem', { lineHeight: '1.2', fontWeight: '600' }],     // 32px

        // H3 (Bento Card Heading)
        'h3-desktop': ['1.75rem', { lineHeight: '1.3', fontWeight: '600' }], // 28px
        'h3-mobile': ['1.5rem', { lineHeight: '1.3', fontWeight: '600' }],   // 24px

        // Body Text
        'body-desktop': ['1.125rem', { lineHeight: '1.6', fontWeight: '400' }], // 18px
        'body-mobile': ['1rem', { lineHeight: '1.6', fontWeight: '400' }],      // 16px

        // Body Bold
        'body-bold-desktop': ['1.125rem', { lineHeight: '1.6', fontWeight: '600' }],
        'body-bold-mobile': ['1rem', { lineHeight: '1.6', fontWeight: '600' }],

        // Caption/Meta
        'caption': ['0.875rem', { lineHeight: '1.4', fontWeight: '400' }],   // 14px

        // Button CTA
        'button': ['1rem', { lineHeight: '1', fontWeight: '500' }],          // 16px
      },
      animation: {
        'float': 'float 6s ease-in-out infinite',
        'pulse-glow': 'pulse-glow 2s ease-in-out infinite',
      },
      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-10px)' },
        },
        'pulse-glow': {
          '0%, 100%': { boxShadow: '0 0 20px rgba(255, 214, 10, 0.3)' },
          '50%': { boxShadow: '0 0 40px rgba(255, 214, 10, 0.5)' },
        },
      },
      // 12-Column Grid System
      gridTemplateColumns: {
        '12': 'repeat(12, 1fr)',
      },
      gap: {
        'grid': '1.5rem', // Standard gutter for 12-column grid
      },
      maxWidth: {
        'container': '1300px', // Max width for main container
      },
    },
  },
  plugins: [
    require('@tailwindcss/line-clamp'),
  ],
}