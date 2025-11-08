/**
 * Theme Management Composable
 * Handles Light/Dark mode switching based on README UI/UX Guideline
 * Fixed for SSR/CSR compatibility
 */

export const useTheme = () => {
  const colorMode = useState<'light' | 'dark'>('colorMode', () => {
    // Initialize safely for SSR
    if (process.client) {
      const savedTheme = localStorage.getItem('theme')
      if (savedTheme === 'dark' || savedTheme === 'light') {
        return savedTheme
      }
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches
      return prefersDark ? 'dark' : 'light'
    }
    return 'light' // SSR default
  })

  // Initialize theme on mount (client-side only)
  const initTheme = () => {
    if (process.client) {
      // Check localStorage for saved preference
      const savedTheme = localStorage.getItem('theme')

      if (savedTheme === 'dark' || savedTheme === 'light') {
        colorMode.value = savedTheme
      } else {
        // Default to system preference
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches
        colorMode.value = prefersDark ? 'dark' : 'light'
      }

      // Apply theme to document
      applyTheme(colorMode.value)
    }
  }

  // Apply theme class to document
  const applyTheme = (theme: 'light' | 'dark') => {
    if (process.client) {
      if (theme === 'dark') {
        document.documentElement.classList.add('dark')
      } else {
        document.documentElement.classList.remove('dark')
      }
    }
  }

  // Toggle between light and dark mode
  const toggleTheme = () => {
    const newTheme = colorMode.value === 'light' ? 'dark' : 'light'
    colorMode.value = newTheme

    if (process.client) {
      localStorage.setItem('theme', newTheme)
      applyTheme(newTheme)
    }
  }

  // Set specific theme
  const setTheme = (theme: 'light' | 'dark') => {
    colorMode.value = theme

    if (process.client) {
      localStorage.setItem('theme', theme)
      applyTheme(theme)
    }
  }

  return {
    colorMode,
    initTheme,
    toggleTheme,
    setTheme
  }
}
