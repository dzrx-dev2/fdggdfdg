<template>
  <div>
    <nav class="mb-6">
      <ol class="flex items-center space-x-2 text-sm text-gray-600">
        <li>
          <Link :href="route('articles.index')" class="hover:text-primary-600">
            Статьи
          </Link>
        </li>
        <li class="flex items-center">
          <ChevronRightIcon class="w-4 h-4" />
        </li>
        <li>
          <Link :href="route('categories.show', { category: article.category.id })" class="hover:text-primary-600">
            {{ article.category.name }}
          </Link>
        </li>
        <li class="flex items-center">
          <ChevronRightIcon class="w-4 h-4" />
        </li>
        <li class="text-gray-900 font-medium truncate">
          {{ article.title }}
        </li>
      </ol>
    </nav>

    <article class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
      <div v-if="article.image" class="relative h-96">
        <img 
          :src="article.image_url" 
          :alt="article.title"
          class="w-full h-full object-cover"
        />
      </div>

      <div class="p-8">
        <div class="mb-8">
          <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            {{ article.title }}
          </h1>
          
          <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
            <div class="flex items-center">
              <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center mr-3">
                <UserCircleIcon class="w-6 h-6 text-primary-600" />
              </div>
              <div>
                <p class="font-medium">{{ article.author.name }}</p>
                <p class="text-xs">{{ formatDate(article.created_at) }}</p>
              </div>
            </div>

            <div class="flex items-center">
              <TagIcon class="w-4 h-4 mr-1" />
              <Link 
                :href="route('categories.show', { category: article.category.id })"
                class="hover:text-primary-600"
              >
                {{ article.category.name }}
              </Link>
            </div>

            <div class="flex items-center space-x-4">
              <div class="flex items-center" :title="`${article.views} просмотров`">
                <EyeIcon class="w-4 h-4 mr-1" />
                <span>{{ article.views }}</span>
              </div>
              <div class="flex items-center" :title="`${article.comments_count} комментариев`">
                <ChatBubbleLeftIcon class="w-4 h-4 mr-1" />
                <span>{{ article.comments_count }}</span>
              </div>
              <div class="flex items-center">
                <ClockIcon class="w-4 h-4 mr-1" />
                <span>{{ readingTime }} мин</span>
              </div>
            </div>
          </div>
        </div>

        <div class="prose prose-lg max-w-none mb-8">
          <div v-html="article.content_html"></div>
        </div>

        <div v-if="canEdit" class="flex items-center space-x-3 pt-6 border-t border-gray-200">
          <Link 
            :href="route('articles.edit', { article: article.id })"
            class="btn btn-secondary"
          >
            <PencilIcon class="w-4 h-4 mr-2" />
            Редактировать
          </Link>
          <button
            @click="deleteArticle"
            class="btn btn-danger"
          >
            <TrashIcon class="w-4 h-4 mr-2" />
            Удалить
          </button>
        </div>
      </div>
    </article>

    <section class="bg-white rounded-xl shadow-md p-8">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">
          Комментарии ({{ article.comments_count }})
        </h2>
      </div>

      <div v-if="$page.props.auth.user" class="mb-8">
        <form @submit.prevent="submitComment">
          <div class="mb-4">
            <label for="comment" class="form-label">Добавить комментарий</label>
            <textarea
              id="comment"
              v-model="form.content"
              rows="4"
              class="form-input"
              :class="{ 'border-red-500': form.errors.content }"
              placeholder="Напишите ваш комментарий..."
              required
            ></textarea>
            <p v-if="form.errors.content" class="mt-1 text-sm text-red-600">
              {{ form.errors.content }}
            </p>
          </div>
          <div class="flex justify-end">
            <button 
              type="submit" 
              class="btn btn-primary"
              :disabled="form.processing"
            >
              <PaperAirplaneIcon class="w-4 h-4 mr-2" />
              {{ form.processing ? 'Отправка...' : 'Отправить' }}
            </button>
          </div>
        </form>
      </div>
      <div v-else class="mb-8 p-4 bg-gray-50 rounded-lg text-center">
        <p class="text-gray-600">
          Чтобы оставить комментарий, пожалуйста, 
          <Link :href="route('login')" class="text-primary-600 hover:underline">войдите</Link>
          или
          <Link :href="route('register')" class="text-primary-600 hover:underline">зарегистрируйтесь</Link>.
        </p>
      </div>

      <div v-if="article.comments.length > 0" class="space-y-6">
        <CommentComponent 
          v-for="comment in article.comments"
          :key="comment.id"
          :comment="comment"
          @deleted="fetchArticle"
        />
      </div>
      <div v-else class="text-center py-12 text-gray-500">
        <ChatBubbleLeftIcon class="w-16 h-16 mx-auto mb-4" />
        <p>Комментариев пока нет. Будьте первым!</p>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import { 
  ChevronRightIcon,
  UserCircleIcon,
  TagIcon,
  EyeIcon,
  ChatBubbleLeftIcon,
  ClockIcon,
  PencilIcon,
  TrashIcon,
  PaperAirplaneIcon
} from '@heroicons/vue/24/outline'
import CommentComponent from './CommentComponent.vue'

const props = defineProps({
  article: {
    type: Object,
    required: true
  }
})

const form = useForm({
  content: ''
})

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const readingTime = computed(() => {
  const wordsPerMinute = 200
  const words = props.article.content.split(/\s+/).length
  return Math.ceil(words / wordsPerMinute)
})

const canEdit = computed(() => {
  const user = window.Laravel?.user
  return user && (user.id === props.article.author_id || user.is_admin)
})

const deleteArticle = () => {
  if (confirm('Вы уверены, что хотите удалить эту статью?')) {
    router.delete(route('articles.destroy', { article: props.article.id }))
  }
}

const submitComment = () => {
  form.post(route('comments.store', { article: props.article.id }), {
    preserveScroll: true,
    onSuccess: () => {
      form.reset()
      fetchArticle()
    }
  })
}

const fetchArticle = () => {
  router.reload({ only: ['article'] })
}
</script>

<style scoped>
.prose {
  color: #374151;
}

.prose h2 {
  @apply text-2xl font-bold text-gray-900 mt-8 mb-4;
}

.prose h3 {
  @apply text-xl font-bold text-gray-900 mt-6 mb-3;
}

.prose p {
  @apply mb-4 leading-relaxed;
}

.prose ul {
  @apply list-disc pl-5 mb-4;
}

.prose ol {
  @apply list-decimal pl-5 mb-4;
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

.btn-danger {
  @apply bg-red-600 text-white hover:bg-red-700;
}

.form-input {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}
</style>