<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-8">Редактировать статью</h1>
      <ArticleForm 
        :article="article"
        :categories="categories"
        @submitted="handleSubmitted"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ArticleForm from '@/Components/ArticleForm.vue'
import { router } from '@inertiajs/vue3'

defineProps({
  article: {
    type: Object,
    required: true
  },
  categories: {
    type: Array,
    required: true
  }
})

const handleSubmitted = () => {
  router.visit(route('show', { article: article.id }))
}
</script>