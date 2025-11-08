<template>
  <div class="min-h-screen bg-bg-primary flex items-center justify-center p-6 pt-24">
    <div v-if="pending" class="text-center">
      <p class="text-body-desktop text-text-secondary animate-pulse">Memuat Form...</p>
    </div>
    <div v-else-if="error || !wisata" class="text-center">
      <h2 class="text-h2-desktop font-heading font-semibold mb-4 text-text-primary">Tidak Ditemukan</h2>
      <p class="text-body-desktop text-text-secondary mb-8">Destinasi ini tidak dapat dimuat.</p>
      <NuxtLink to="/" class="form-nav-button-primary">Kembali ke Beranda</NuxtLink>
    </div>
    <div v-else class="w-full max-w-2xl">
      <!-- Progress Bar -->
      <div class="mb-8">
        <div class="h-1 bg-border-subtle rounded-full">
          <div class="h-1 bg-accent-primary rounded-full transition-all duration-500 ease-out" :style="{ width: `${(currentStep / 4) * 100}%` }"></div>
        </div>
        <p class="text-caption text-text-secondary text-right mt-2">Step {{ currentStep }} of 4</p>
      </div>

      <div class="relative">
          <!-- Step 1: Core Info -->
          <div v-if="currentStep === 1" key="step1" class="form-step">
            <h2 class="form-title">Mengedit: {{ form.nama_wisata }}</h2>
            <div class="space-y-6 mt-8">
              <div>
                <label for="nama_wisata" class="form-label">Nama Destinasi</label>
                <input id="nama_wisata" v-model="form.nama_wisata" type="text" class="form-input" />
                <p v-if="errors.nama_wisata" class="form-error-message">{{ errors.nama_wisata }}</p>
              </div>
              <div>
                <label for="lokasi" class="form-label">Lokasi</label>
                <input id="lokasi" v-model="form.lokasi" type="text" class="form-input" />
                <p v-if="errors.lokasi" class="form-error-message">{{ errors.lokasi }}</p>
              </div>
            </div>
          </div>

          <!-- Step 2: Kategori dan Ringkasan -->
          <div v-else-if="currentStep === 2" key="step2" class="form-step">
            <h2 class="form-title">Kategori dan Ringkasan</h2>
            <div class="space-y-6 mt-8">
              <div>
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" v-model="form.kategori" class="form-input appearance-none">
                  <option>Diving</option>
                  <option>Pantai</option>
                  <option>Pulau</option>
                  <option>Snorkeling</option>
                  <option>Taman Laut</option>
                  <option>Restoran Seafood</option>
                  <option>Cafe</option>
                  <option>Wisata Alam</option>
                  <option>Wisata Sejarah Maritim</option>
                  <option>Surfing</option>
                  <option>Island Hopping</option>
                </select>
              </div>
              <div>
                <label for="deskripsi" class="form-label">Deskripsi Singkat (untuk card)</label>
                <textarea id="deskripsi" v-model="form.deskripsi" rows="3" placeholder="Ringkasan singkat 1-2 kalimat..." class="form-input" maxlength="200"></textarea>
                <p class="text-caption text-text-secondary mt-1">{{ form.deskripsi?.length || 0 }}/200 karakter</p>
                <p v-if="errors.deskripsi" class="form-error-message">{{ errors.deskripsi }}</p>
              </div>
            </div>
          </div>

          <!-- Step 3: Rich Content Editor -->
          <div v-else-if="currentStep === 3" key="step3" class="form-step">
            <h2 class="form-title">Konten Artikel</h2>
            <p class="text-body-mobile text-text-secondary mb-4">Edit artikel lengkap dengan gambar dan formatting</p>
            <div class="mt-8">
              <RichTextEditor v-model="form.content" />
            </div>
          </div>

          <!-- Step 4: Image & Rating -->
          <div v-else-if="currentStep === 4" key="step4" class="form-step">
            <h2 class="form-title">Sentuhan akhir.</h2>
            <div class="space-y-6 mt-8">
              <div>
                <label class="form-label">Gambar Saat Ini</label>
                <img v-if="form.gambar_url" :src="form.gambar_url" alt="Current" class="w-full max-w-md h-48 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600 mb-4" />
                <label for="gambar" class="form-label mt-4">Upload Gambar Baru (Opsional)</label>
                <input
                  id="gambar"
                  type="file"
                  accept="image/*"
                  @change="handleImageUpload"
                  class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-400 file:text-gray-900 file:font-medium hover:file:bg-yellow-500 file:cursor-pointer"
                />
                <p class="text-caption text-text-secondary mt-2">Format: JPG, PNG, GIF (Max: 2MB)</p>
                <div v-if="imagePreview" class="mt-4">
                  <p class="text-caption text-text-secondary mb-2">Preview Gambar Baru:</p>
                  <img :src="imagePreview" alt="Preview" class="w-full max-w-md h-48 object-cover rounded-lg border-2 border-yellow-400" />
                </div>
              </div>
              <div>
                <label for="rating" class="form-label">Rating (1-5)</label>
                <input id="rating" v-model.number="form.rating" type="number" min="1" max="5" step="0.1" class="form-input" />
              </div>
            </div>
          </div>
      </div>

      <!-- Navigation -->
      <div class="flex justify-between items-center mt-10 relative z-20">
        <button type="button" @click="prevStep" :disabled="currentStep === 1" class="form-nav-button disabled:opacity-50 disabled:cursor-not-allowed">
          Kembali
        </button>
        <button type="button" v-if="currentStep < 4" @click="nextStep" class="form-nav-button-primary">
          Lanjut
        </button>
        <button type="button" v-if="currentStep === 4" @click="handleSubmit" :disabled="isSubmitting" class="form-nav-button-primary disabled:opacity-50 disabled:cursor-not-allowed">
          {{ isSubmitting ? 'Menyimpan Perubahan...' : 'Perbarui Destinasi' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Wisata, WisataFormData } from '~/types/wisata';
import { useWisata } from '~/composables/useWisata';

const route = useRoute();
const router = useRouter();
const { getWisata, updateWisata } = useWisata();
const wisataId = route.params.id as string;

useHead({ title: 'Edit Destinasi' });

const { data: wisata, pending, error } = await useAsyncData<Wisata | null>(
  `wisata-edit-${wisataId}`,
  () => getWisata(wisataId),
  { default: () => null }
);

const currentStep = ref(1);
const isSubmitting = ref(false);
const imageFile = ref<File | null>(null);
const imagePreview = ref<string | null>(null);

const form = reactive<Partial<WisataFormData>>({});
const errors = reactive({
  nama_wisata: '',
  lokasi: '',
  deskripsi: '',
});

watch(wisata, (newWisata) => {
  if (newWisata) {
    Object.assign(form, {
      nama_wisata: newWisata.nama_wisata,
      lokasi: newWisata.lokasi,
      kategori: newWisata.kategori,
      deskripsi: newWisata.deskripsi,
      content: newWisata.content || '',
      rating: newWisata.rating,
      gambar_url: newWisata.gambar_url,
    });
  }
}, { immediate: true });

const validateStep = () => {
  let isValid = true;
  // Clear previous errors
  Object.keys(errors).forEach(key => errors[key] = '');

  if (currentStep.value === 1) {
    if (!form.nama_wisata) {
      errors.nama_wisata = 'Nama destinasi tidak boleh kosong.';
      isValid = false;
    }
    if (!form.lokasi) {
      errors.lokasi = 'Lokasi tidak boleh kosong.';
      isValid = false;
    }
  }

  if (currentStep.value === 2) {
    if (!form.deskripsi) {
      errors.deskripsi = 'Deskripsi tidak boleh kosong.';
      isValid = false;
    }
  }
  
  return isValid;
};

const nextStep = () => {
  if (validateStep()) {
    if (currentStep.value < 4) {
      currentStep.value++;
    }
  }
};

const prevStep = () => {
  if (currentStep.value > 1) {
    currentStep.value--;
  }
};

const handleImageUpload = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];

  if (file) {
    // Validate file size (2MB max)
    if (file.size > 2 * 1024 * 1024) {
      const toast = useToast();
      toast.error('Ukuran file maksimal 2MB');
      target.value = '';
      return;
    }

    imageFile.value = file;

    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
  }
};

const handleSubmit = async () => {
  if (!wisata.value) return;
  isSubmitting.value = true;
  const toast = useToast();
  try {
    const formData = new FormData();

    // Add form fields
    Object.entries(form).forEach(([key, value]) => {
      if (value !== null && value !== undefined && key !== 'gambar_url') {
        formData.append(key, String(value));
      }
    });

    // Add image file if new one is selected
    if (imageFile.value) {
      formData.append('gambar', imageFile.value);
    }

    await updateWisata(wisata.value.id_wisata, formData);
    toast.success('✅ Destinasi berhasil diperbarui!');
    setTimeout(() => {
      router.push(`/wisata/${wisata.value.id_wisata}`);
    }, 500);
  } catch (error: any) {
    toast.error(error.message || 'Gagal memperbarui destinasi');
  } finally {
    isSubmitting.value = false;
  }
};

// Debug: Check if component is mounted on client
onMounted(() => {
  console.log('Edit page mounted on client');
  console.log('currentStep:', currentStep.value);
  console.log('process.client:', process.client);
});
</script>

<style scoped>
.form-title { @apply text-h2-mobile md:text-h2-desktop font-heading font-semibold text-text-primary; }
.form-label { @apply block text-caption font-medium text-text-secondary mb-2; }
.form-input { @apply w-full p-4 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white border-2 border-gray-300 dark:border-gray-600 focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400 focus:ring-opacity-30 transition-all duration-200 shadow-sm; }
.form-nav-button { @apply text-text-secondary hover:text-text-primary transition-colors text-body-mobile font-heading font-medium; }
.form-nav-button-primary { @apply bg-yellow-400 text-gray-900 font-heading font-medium text-button py-3 px-8 rounded-lg transform transition-all duration-300 ease-out hover:scale-105 hover:bg-yellow-500 shadow-lg cursor-pointer; }
.form-error-message { @apply text-red-500 text-caption mt-2; }
</style>