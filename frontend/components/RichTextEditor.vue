<template>
  <div class="rich-text-editor">
    <!-- Toolbar -->
    <div v-if="editor" class="editor-toolbar">
      <button type="button" @click="editor.chain().focus().toggleBold().run()" :class="{ 'is-active': editor.isActive('bold') }" class="toolbar-btn">
        <strong>B</strong>
      </button>
      <button type="button" @click="editor.chain().focus().toggleItalic().run()" :class="{ 'is-active': editor.isActive('italic') }" class="toolbar-btn">
        <em>I</em>
      </button>
      <button type="button" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()" :class="{ 'is-active': editor.isActive('heading', { level: 2 }) }" class="toolbar-btn">
        H2
      </button>
      <button type="button" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()" :class="{ 'is-active': editor.isActive('heading', { level: 3 }) }" class="toolbar-btn">
        H3
      </button>
      <div class="toolbar-divider"></div>
      <button type="button" @click="editor.chain().focus().toggleBulletList().run()" :class="{ 'is-active': editor.isActive('bulletList') }" class="toolbar-btn">
        • List
      </button>
      <button type="button" @click="editor.chain().focus().toggleOrderedList().run()" :class="{ 'is-active': editor.isActive('orderedList') }" class="toolbar-btn">
        1. List
      </button>
      <div class="toolbar-divider"></div>
      <button type="button" @click="addImage" class="toolbar-btn">
        🖼️ Image
      </button>
      <button type="button" @click="setLink" class="toolbar-btn" :class="{ 'is-active': editor.isActive('link') }">
        🔗 Link
      </button>
    </div>

    <!-- Editor Content -->
    <EditorContent :editor="editor" class="editor-content" />
  </div>
</template>

<script setup lang="ts">
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Image from '@tiptap/extension-image'
import Link from '@tiptap/extension-link'
import Placeholder from '@tiptap/extension-placeholder'
import TextAlign from '@tiptap/extension-text-align'

const props = defineProps<{
  modelValue: string
}>()

const emit = defineEmits<{
  'update:modelValue': [value: string]
}>()

const editor = useEditor({
  content: props.modelValue,
  extensions: [
    StarterKit,
    Image.configure({
      HTMLAttributes: {
        class: 'editor-image',
      },
    }),
    Link.configure({
      openOnClick: false,
      HTMLAttributes: {
        class: 'editor-link',
      },
    }),
    Placeholder.configure({
      placeholder: 'Tulis konten destinasi wisata yang menarik... Kamu bisa menambahkan gambar, link, dan formatting.',
    }),
    TextAlign.configure({
      types: ['heading', 'paragraph'],
    }),
  ],
  editorProps: {
    attributes: {
      class: 'prose prose-sm sm:prose lg:prose-lg xl:prose-xl focus:outline-none',
    },
  },
  onUpdate: ({ editor }) => {
    emit('update:modelValue', editor.getHTML())
  },
})

const addImage = () => {
  const url = window.prompt('Masukkan URL gambar:')
  if (url && editor.value) {
    editor.value.chain().focus().setImage({ src: url }).run()
  }
}

const setLink = () => {
  const previousUrl = editor.value?.getAttributes('link').href
  const url = window.prompt('Masukkan URL link:', previousUrl)

  if (url === null) {
    return
  }

  if (url === '') {
    editor.value?.chain().focus().extendMarkRange('link').unsetLink().run()
    return
  }

  editor.value?.chain().focus().extendMarkRange('link').setLink({ href: url }).run()
}

watch(() => props.modelValue, (value) => {
  const isSame = editor.value?.getHTML() === value
  if (!isSame && editor.value) {
    editor.value.commands.setContent(value, false)
  }
})

onBeforeUnmount(() => {
  editor.value?.destroy()
})
</script>

<style scoped>
.rich-text-editor {
  @apply border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-white dark:bg-gray-800;
}

.editor-toolbar {
  @apply flex items-center gap-1 p-2 border-b-2 border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 flex-wrap;
}

.toolbar-btn {
  @apply px-3 py-1.5 rounded bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-sm font-medium;
}

.toolbar-btn.is-active {
  @apply bg-yellow-400 border-yellow-500 text-gray-900;
}

.toolbar-divider {
  @apply w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1;
}

.editor-content {
  @apply p-4 min-h-[400px] max-h-[600px] overflow-y-auto;
}

/* Editor content styles */
:deep(.ProseMirror) {
  @apply text-gray-900 dark:text-white;
}

:deep(.ProseMirror p.is-editor-empty:first-child::before) {
  @apply text-gray-400 dark:text-gray-500;
  content: attr(data-placeholder);
  float: left;
  height: 0;
  pointer-events: none;
}

:deep(.ProseMirror h2) {
  @apply text-2xl font-bold mt-6 mb-4 text-gray-900 dark:text-white;
}

:deep(.ProseMirror h3) {
  @apply text-xl font-semibold mt-4 mb-3 text-gray-900 dark:text-white;
}

:deep(.ProseMirror ul),
:deep(.ProseMirror ol) {
  @apply pl-6 my-4;
}

:deep(.ProseMirror li) {
  @apply mb-2;
}

:deep(.ProseMirror .editor-image) {
  @apply max-w-full h-auto rounded-lg my-4 shadow-lg;
}

:deep(.ProseMirror .editor-link) {
  @apply text-yellow-500 hover:text-yellow-600 underline;
}

:deep(.ProseMirror strong) {
  @apply font-bold text-gray-900 dark:text-white;
}

:deep(.ProseMirror em) {
  @apply italic;
}
</style>
