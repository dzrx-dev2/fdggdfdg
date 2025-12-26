<template>
  <div>
    <form @submit.prevent="submit">

      <div class="mb-6">
        <label for="title" class="form-label">Заголовок *</label>
        <input
          id="title"
          v-model="form.title"
          type="text"
          class="form-input"
          :class="{ 'border-red-500': form.errors.title }"
          placeholder="Введите заголовок статьи"
          required
        />
        <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
          {{ form.errors.title }}
        </p>
      </div>

      <div class="mb-6">
        <label for="category_id" class="form-label">Категория *</label>
        <select
          id="category_id"
          v-model="form.category_id"
          class="form-input"
          :class="{ 'border-red-500': form.errors.category_id }"
          required
        >
          <option value="" disabled>Выберите категорию</option>
          <option
            v-for="category in categories"
            :key="category.id"
            :value="category.id"
          >
            {{ category.name }}
          </option>
        </select>
        <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">
          {{ form.errors.category_id }}
        </p>
      </div>

      <div class="mb-6">
        <label for="image" class="form-label">Изображение</label>

        <div v-if="imagePreview || form.image" class="mb-4">
          <div class="relative inline-block">
            <img 
              :src="imagePreview || (form.image ? URL.createObjectURL(form.image) : article?.image_url)" 
              alt="Preview" 
              class="w-64 h-48 object-cover rounded-lg"
            />
            <button
              v-if="imagePreview || form.image"
              type="button"
              @click="removeImage"
              class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600"
            >
              <XMarkIcon class="w-4 h-4" />
            </button>
          </div>
        </div>

        <div class="flex items-center">
          <label 
            for="image-upload"
            class="cursor-pointer bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 transition-colors"
          >
            <PhotoIcon class="w-5 h-5 inline mr-2" />
            {{ imagePreview || form.image ? 'Изменить изображение' : 'Загрузить изображение' }}
          </label>
          <input
            id="image-upload"
            type="file"
            accept="image/*"
            @change="handleImageUpload"
            class="hidden"
          />
          <span v-if="form.image" class="ml-3 text-sm text-gray-500">
            {{ form.image.name }}
          </span>
        </div>
        
        <p v-if="form.errors.image" class="mt-1 text-sm text-red-600">
          {{ form.errors.image }}
        </p>
        <p class="mt-1 text-sm text-gray-500">
          Максимальный размер: 2MB. Допустимые форматы: JPG, PNG, GIF
        </p>
      </div>

      <div class="mb-6">
        <label for="content" class="form-label">Содержимое *</label>
        <textarea
          id="content"
          v-model="form.content"
          rows="12"
          class="form-input font-mono"
          :class="{ 'border-red-500': form.errors.content }"
          placeholder="Напишите содержимое статьи..."
          required
        ></textarea>
        <p v-if="form.errors.content" class="mt-1 text-sm text-red-600">
          {{ form.errors.content }}
        </p>
        <div class="mt-2 flex items-center justify-between text-sm text-gray-500">
          <span>
            {{ wordCount }} слов, примерно {{ readingTime }} мин чтения
          </span>
          <div class="flex items-center space-x-4">
            <button
              type="button"
              @click="formatText('bold')"
              class="p-1 hover:bg-gray-100 rounded"
              title="Жирный"
            >
              <BoldIcon class="w-5 h-5" />
            </button>
            <button
              type="button"
              @click="formatText('italic')"
              class="p-1 hover:bg-gray-100 rounded"
              title="Курсив"
            >
              <ItalicIcon class="w-5 h-5" />
            </button>
            <button
              type="button"
              @click="formatText('link')"
              class="p-1 hover:bg-gray-100 rounded"
              title="Ссылка"
            >
              <LinkIcon class="w-5 h-5" />
            </button>
          </div>
        </div>
      </div>

      <div class="mb-6">
        <label class="flex items-center">
          <input
            v-model="form.is_published"
            type="checkbox"
            class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50"
          />
          <span class="ml-2 text-sm text-gray-700">
            Опубликовать сразу
          </span>
        </label>
      </div>

      <div class="flex items-center justify-between pt-6 border-t border-gray-200">
        <div>
          <Link 
            :href="article ? route('articles.show', { article: article.id }) : route('articles.index')"
            class="btn btn-secondary"
          >
            Отмена
          </Link>
        </div>
        <div class="flex items-center space-x-3">
          <button
            v-if="article"
            type="button"
            @click="saveDraft"
            class="btn btn-secondary"
            :disabled="form.processing"
          >
            Сохранить черновик
          </button>
          <button
            type="submit"
            class="btn btn-primary"
            :disabled="form.processing"
          >
            <PaperAirplaneIcon class="w-4 h-4 mr-2" />
            {{ form.processing ? 'Сохранение...' : (article ? 'Обновить статью' : 'Опубликовать') }}
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { 
  PhotoIcon,
  XMarkIcon,
  BoldIcon,
  ItalicIcon,
  LinkIcon,
  PaperAirplaneIcon 
} from '@heroicons/vue/24/outline'

const props = defineProps({
  article: {
    type: Object,
    default: null
  },
  categories: {
    type: Array,
    required: true
  }
})

const emit = defineEmits(['submitted'])

const form = useForm({
  title: props.article?.title || '',
  content: props.article?.content || '',
  category_id: props.article?.category_id || '',
  image: null,
  is_published: props.article?.is_published ?? true,
  _method: props.article ? 'PUT' : 'POST'
})

const imagePreview = ref(props.article?.image_url || null)

const wordCount = computed(() => {
  return form.content.trim().split(/\s+/).filter(word => word.length > 0).length
})

const readingTime = computed(() => {
  const wordsPerMinute = 200
  return Math.ceil(wordCount.value / wordsPerMinute)
})

const handleImageUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.image = file
    imagePreview.value = URL.createObjectURL(file)
  }
}

const removeImage = () => {
  form.image = null
  imagePreview.value = null

  if (props.article?.image_url) {
    form.delete_image = true
  }
}

const formatText = (type) => {
  const textarea = document.getElementById('content')
  const start = textarea.selectionStart
  const end = textarea.selectionEnd
  const selectedText = form.content.substring(start, end)
  
  let formattedText = ''
  
  switch (type) {
    case 'bold':
      formattedText = `**${selectedText}**`
      break
    case 'italic':
      formattedText = `*${selectedText}*`
      break
    case 'link':
      const url = prompt('Введите URL:', 'https://')
      if (url) {
        formattedText = `[${selectedText}](${url})`
      }
      break
  }
  
  if (formattedText) {
    form.content = form.content.substring(0, start) + 
                   formattedText + 
                   form.content.substring(end)

    setTimeout(() => {
      textarea.focus()
      textarea.setSelectionRange(start + formattedText.length, start + formattedText.length)
    }, 0)
  }
}

const saveDraft = () => {
  form.is_published = false
  submit()
}

const submit = () => {
  if (props.article) {
    form.post(route('articles.update', { article: props.article.id }), {
      onSuccess: () => emit('submitted')
    })
  } else {
    form.post(route('articles.store'), {
      onSuccess: () => emit('submitted')
    })
  }
}

watch(() => props.article, (newArticle) => {
  if (newArticle) {
    form.title = newArticle.title
    form.content = newArticle.content
    form.category_id = newArticle.category_id
    form.is_published = newArticle.is_published
    imagePreview.value = newArticle.image_url
  }
}, { immediate: true })
</script>

<style scoped>
.form-input {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}

.btn {
  @apply px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center;
}

.btn-primary {
  @apply bg-primary-600 text-white hover:bg-primary-700;
}

.btn-secondary {
  @apply bg-gray-200 text-gray-800 hover:bg-gray-300;
}
</style>