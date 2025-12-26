<template>
  <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
    <div v-if="article.image" class="h-48 overflow-hidden">
      <img 
        :src="article.image_url" 
        :alt="article.title"
        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
      />
    </div>

    <div class="p-6">
      <div class="mb-3">
        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-primary-100 text-primary-800">
          {{ article.category.name }}
        </span>
      </div>

      <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
        <Link :href="route('articles.show', { article: article.id })" class="hover:text-primary-600 transition-colors">
          {{ article.title }}
        </Link>
      </h3>

      <p class="text-gray-600 mb-4 line-clamp-3">
        {{ article.excerpt }}
      </p>

      <div class="flex items-center justify-between text-sm text-gray-500">
        <div class="flex items-center space-x-4">
          <div class="flex items-center">
            <UserCircleIcon class="w-4 h-4 mr-1" />
            <span>{{ article.author.name }}</span>
          </div>

          <div class="flex items-center">
            <CalendarIcon class="w-4 h-4 mr-1" />
            <span>{{ formatDate(article.created_at) }}</span>
          </div>
        </div>

        <div class="flex items-center space-x-3">

          <div class="flex items-center" :title="`${article.views} просмотров`">
            <EyeIcon class="w-4 h-4 mr-1" />
            <span>{{ article.views }}</span>
          </div>

          <div class="flex items-center" :title="`${article.comments_count} комментариев`">
            <ChatBubbleLeftIcon class="w-4 h-4 mr-1" />
            <span>{{ article.comments_count }}</span>
          </div>
        </div>
      </div>

      <div v-if="canEdit" class="mt-4 pt-4 border-t border-gray-100 flex justify-end space-x-2">
        <Link 
          :href="route('articles.edit', { article: article.id })"
          class="px-3 py-1 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          Редактировать
        </Link>
        <button
          @click="deleteArticle"
          class="px-3 py-1 text-sm rounded-lg border border-red-300 text-red-700 hover:bg-red-50"
        >
          Удалить
        </button>
      </div>
    </div>
  </article>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import { 
  UserCircleIcon, 
  CalendarIcon, 
  EyeIcon, 
  ChatBubbleLeftIcon 
} from '@heroicons/vue/24/outline'

const props = defineProps({
  article: {
    type: Object,
    required: true
  }
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
}

const canEdit = computed(() => {
  const user = window.Laravel?.user
  return user && (user.id === props.article.author_id || user.is_admin)
})

const deleteArticle = () => {
  if (confirm('Вы уверены, что хотите удалить эту статью?')) {
    router.delete(route('articles.destroy', { article: props.article.id }), {
      preserveScroll: true,
      onSuccess: () => {
        //
      }
    })
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>