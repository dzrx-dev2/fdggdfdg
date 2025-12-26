<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Статьи</h1>
        <Link 
          v-if="$page.props.auth.user"
          :href="route('articles.create')"
          class="btn btn-primary"
        >
          <PlusIcon class="w-5 h-5 mr-2 inline" />
          Новая статья
        </Link>
      </div>

      <ArticleList 
        :articles="articles.data"
        :categories="categories"
        :pagination="articles.meta"
        :filters="filters"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ArticleList from '@/Components/ArticleList.vue'
import { Link } from '@inertiajs/vue3'
import { PlusIcon } from '@heroicons/vue/24/outline'

defineProps({
  articles: {
    type: Object,
    required: true
  },
  categories: {
    type: Array,
    required: true
  },
  filters: {
    type: Object,
    default: () => ({})
  }
})
</script>

<style scoped>
.btn {
  @apply px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center;
}

.btn-primary {
  @apply bg-primary-600 text-white hover:bg-primary-700;
}
</style>