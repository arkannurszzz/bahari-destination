export interface Wisata {
  id_wisata: number
  nama_wisata: string
  lokasi: string
  kategori: 'Pantai' | 'Pulau' | 'Snorkeling' | 'Diving'
  deskripsi: string
  content?: string
  rating: number
  gambar_url: string
  created_at: string
  updated_at: string
}

export interface WisataFormData {
  nama_wisata: string
  lokasi: string
  kategori: 'Pantai' | 'Pulau' | 'Snorkeling' | 'Diving'
  deskripsi: string
  content?: string
  rating: number
  gambar_url?: string
  gambar?: File
}

export interface ApiResponse<T> {
  success: boolean
  message: string
  data: T
}