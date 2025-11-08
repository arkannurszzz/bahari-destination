<template>
  <div class="min-h-screen bg-bg-primary flex items-center justify-center p-6 pt-24">
    <div class="w-full max-w-2xl">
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
            <h2 class="form-title">Ceritakan tentang tempat ini.</h2>
            <div class="space-y-6 mt-8">
              <div>
                <label for="nama_wisata" class="form-label">Nama Destinasi</label>
                <input id="nama_wisata" v-model="form.nama_wisata" type="text" placeholder="mis., Raja Ampat" class="form-input" />
                <p v-if="errors.nama_wisata" class="form-error-message">{{ errors.nama_wisata }}</p>
              </div>
              <div>
                <label for="lokasi" class="form-label">Lokasi</label>
                <input id="lokasi" v-model="form.lokasi" type="text" placeholder="mis., Papua Barat, Indonesia" class="form-input" />
                <p v-if="errors.lokasi" class="form-error-message">{{ errors.lokasi }}</p>
              </div>
            </div>
          </div>

          <!-- Step 2: Category & Short Description -->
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
                <p class="text-caption text-text-secondary mt-1">{{ form.deskripsi.length }}/200 karakter</p>
                <p v-if="errors.deskripsi" class="form-error-message">{{ errors.deskripsi }}</p>
              </div>
            </div>
          </div>

          <!-- Step 3: Rich Content -->
          <div v-else-if="currentStep === 3" key="step3" class="form-step">
            <h2 class="form-title">Konten Artikel</h2>
            <p class="text-body-mobile text-text-secondary mb-4">Tulis artikel lengkap dengan gambar dan formatting</p>
            <div class="mt-8">
              <RichTextEditor v-model="form.content" />
            </div>
          </div>

          <!-- Step 4: Image & Rating -->
          <div v-else-if="currentStep === 4" key="step4" class="form-step">
            <h2 class="form-title">Sentuhan akhir.</h2>
            <div class="space-y-6 mt-8">
              <div>
                <label for="gambar" class="form-label">Upload Gambar</label>
                <input
                  id="gambar"
                  type="file"
                  accept="image/*"
                  @change="handleImageUpload"
                  class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-400 file:text-gray-900 file:font-medium hover:file:bg-yellow-500 file:cursor-pointer"
                />
                <p class="text-caption text-text-secondary mt-2">Format: JPG, PNG, GIF (Max: 2MB)</p>
                <div v-if="imagePreview" class="mt-4">
                  <img :src="imagePreview" alt="Preview" class="w-full max-w-md h-48 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600" />
                </div>
              </div>
              <div>
                <label for="rating" class="form-label">Rating (1-5)</label>
                <input id="rating" v-model.number="form.rating" type="number" min="1" max="5" step="0.1" placeholder="mis., 4.8" class="form-input" />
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
          {{ isSubmitting ? 'Mengirim...' : 'Kirim Destinasi' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { WisataFormData } from '~/types/wisata';
import { useWisata } from '~/composables/useWisata';

useHead({ title: 'Tambah Destinasi Baru' });

const { createWisata } = useWisata();
const router = useRouter();

const currentStep = ref(1);
const isSubmitting = ref(false);
const imageFile = ref<File | null>(null);
const imagePreview = ref<string | null>(null);

const form = reactive({
  nama_wisata: '',
  lokasi: '',
  kategori: 'Diving',
  deskripsi: '',
  content: '',
  rating: 4.5,
  gambar_url: '',
});

const errors = reactive({
  nama_wisata: '',
  lokasi: '',
  deskripsi: '',
});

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
  isSubmitting.value = true;
  const toast = useToast();
  try {
    const formData = new FormData();

    // Add form fields
    Object.entries(form).forEach(([key, value]) => {
      if (key !== 'gambar_url') { // Skip gambar_url if we have file
        formData.append(key, String(value));
      }
    });

    // Add image file if selected
    if (imageFile.value) {
      formData.append('gambar', imageFile.value);
    }

    await createWisata(formData);
    toast.success('✅ Destinasi berhasil ditambahkan!');
    setTimeout(() => {
      router.push('/');
    }, 500);
  } catch (error: any) {
    toast.error(error.message || 'Gagal menambahkan destinasi');
  } finally {
    isSubmitting.value = false;
  }
};

// Debug: Check if component is mounted on client
onMounted(() => {
  console.log('Add page mounted on client');
  console.log('currentStep:', currentStep.value);
  console.log('process.client:', process.client);
});
</script>

<style scoped>
.form-title {
  @apply text-h2-mobile md:text-h2-desktop font-heading font-semibold text-text-primary;
}
.form-label {
  @apply block text-caption font-medium text-text-secondary mb-2;
}
.form-input {
  @apply w-full p-4 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white border-2 border-gray-300 dark:border-gray-600 focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400 focus:ring-opacity-30 transition-all duration-200 shadow-sm;
}
.form-nav-button {
  @apply text-text-secondary hover:text-text-primary transition-colors text-body-mobile font-heading font-medium;
}
.form-nav-button-primary {
  @apply bg-yellow-400 text-gray-900 font-heading font-medium text-button py-3 px-8 rounded-lg transform transition-all duration-300 ease-out hover:scale-105 hover:bg-yellow-500 shadow-lg cursor-pointer;
}
.form-error-message {
  @apply text-red-500 text-caption mt-2;
}
</style>