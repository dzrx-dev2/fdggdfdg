<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <ArticleDetail :article="article" />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ArticleDetail from '@/Components/ArticleDetail.vue'

defineProps({
  article: {
    type: Object,
    required: true
  }
})
</script>