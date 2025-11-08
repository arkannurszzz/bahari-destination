export const useWisata = () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiBase

  // Get all wisata
  const getWisatas = async (params = {}) => {
    try {
      const response = await $fetch(`${apiBase}/wisata`, {
        method: 'GET',
        query: params,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      })

      console.log('✅ API Response:', response)
      console.log('📊 Data array:', response.data)
      console.log('📈 Total items:', response.data?.length || 0)

      return response.data || []
    } catch (error) {
      console.error('❌ Error fetching wisata:', error)
      // Return empty array on error to prevent crashes
      return []
    }
  }

  // Get single wisata
  const getWisata = async (id: string | number) => {
    try {
      const response = await $fetch(`${apiBase}/wisata/${id}`)
      return response.data
    } catch (error) {
      console.error('Error fetching wisata:', error)
      throw error
    }
  }

  // Create wisata
  const createWisata = async (formData: FormData) => {
    try {
      const response = await $fetch(`${apiBase}/wisata`, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json'
        }
      })
      return response
    } catch (error: any) {
      console.error('Error creating wisata:', error)
      const message = error?.data?.message || error?.message || 'Gagal menambahkan destinasi'
      throw new Error(message)
    }
  }

  // Update wisata
  const updateWisata = async (id: string | number, formData: FormData) => {
    try {
      formData.append('_method', 'PUT');
      const response = await $fetch(`${apiBase}/wisata/${id}`, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json'
        }
      })
      return response
    } catch (error: any) {
      console.error('Error updating wisata:', error)
      const message = error?.data?.message || error?.message || 'Gagal memperbarui destinasi'
      throw new Error(message)
    }
  }

  // Delete wisata
  const deleteWisata = async (id: string | number) => {
    try {
      const response = await $fetch(`${apiBase}/wisata/${id}`, {
        method: 'DELETE'
      })
      return response
    } catch (error) {
      console.error('Error deleting wisata:', error)
      throw error
    }
  }

  // Search wisata (dedicated search endpoint)
  const searchWisata = async (query: string) => {
    try {
      const response = await $fetch(`${apiBase}/wisata/search`, {
        method: 'GET',
        query: { q: query },
        headers: {
          'Accept': 'application/json'
        }
      })
      return response.data || []
    } catch (error: any) {
      console.error('Error searching wisata:', error)
      return []
    }
  }

  // Filter by category
  const filterByCategory = async (category: string) => {
    try {
      const response = await $fetch(`${apiBase}/wisata`, {
        method: 'GET',
        query: { kategori: category }
      })
      return response.data
    } catch (error) {
      console.error('Error filtering wisata:', error)
      throw error
    }
  }

  return {
    getWisatas,
    getWisata,
    createWisata,
    updateWisata,
    deleteWisata,
    searchWisata,
    filterByCategory
  }
}