<template>
  <form class="space-y-6">
    <div>
      <label 
        for="email" 
        class="block text-sm font-medium text-textSecondary mb-2"
      >
        Email Anda
      </label>
      <input 
        type="email" 
        id="email" 
        class="
          w-full p-3
          bg-bgSecondary      text-textPrimary    border border-gray-700
          rounded-lg
          focus:ring-accent   focus:border-accent
          placeholder-gray-500
        " 
        placeholder="nama@domain.com"
      >
    </div>
    
    <div>
      <label 
        for="message" 
        class="block text-sm font-medium text-textSecondary mb-2"
      >
        Pesan Anda
      </label>
      <textarea 
        id="message" 
        rows="4"
        class="
          w-full p-3
          bg-bgSecondary
          text-textPrimary
          border border-gray-700
          rounded-lg
          focus:ring-accent
          focus:border-accent
          placeholder-gray-500
        "
        placeholder="Tulis pesan Anda..."
      ></textarea>
    </div>
    
    <div>
      <button 
        type="submit" 
        class="
          w-full px-5 py-3 
          text-base font-medium text-center text-white
          bg-accent           rounded-lg
          hover:bg-opacity-90
          transition-colors duration-200
        "
      >
        Kirim Pesan
      </button>
    </div>
  </form>
</template>