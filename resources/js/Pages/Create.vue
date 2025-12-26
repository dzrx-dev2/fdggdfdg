<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-8">Создать статью</h1>
      <ArticleForm 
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
  categories: {
    type: Array,
    required: true
  }
})

const handleSubmitted = () => {
  router.visit(route('articles.index'))
}
</script>