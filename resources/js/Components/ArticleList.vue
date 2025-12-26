<template>
  <div>
    <div class="card mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
          <label class="form-label">Поиск статей</label>
          <div class="relative">
            <input 
              v-model="search"
              type="text"
              placeholder="Начните вводить название..."
              class="form-input pl-10"
              @input="handleSearch"
            >
            <MagnifyingGlassIcon class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
          </div>
        </div>

        <div>
          <label class="form-label">Категория</label>
          <select 
            v-model="category"
            class="form-input"
            @change="applyFilters"
          >
            <option value="">Все категории</option>
            <option 
              v-for="cat in categories"
              :key="cat.id"
              :value="cat.id"
            >
              {{ cat.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="form-label">Сортировка</label>
          <select 
            v-model="sort"
            class="form-input"
            @change="applyFilters"
          >
            <option value="newest">Сначала новые</option>
            <option value="popular">Популярные</option>
            <option value="commented">С комментариями</option>
            <option value="views">По просмотрам</option>
          </select>
        </div>
      </div>
    </div>

    <div v-if="articles.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <ArticleCard 
        v-for="article in articles"
        :key="article.id"
        :article="article"
      />
    </div>

    <div v-else class="text-center py-12">
      <NewspaperIcon class="w-16 h-16 mx-auto text-gray-400" />
      <h3 class="mt-4 text-lg font-medium text-gray-900">Статьи не найдены</h3>
      <p class="mt-2 text-gray-600">Попробуйте изменить параметры поиска</p>
      <button 
        @click="resetFilters"
        class="mt-4 btn btn-primary"
      >
        Сбросить фильтры
      </button>
    </div>

    <div v-if="pagination.last_page > 1" class="mt-8">
      <nav class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
          Показано с {{ pagination.from }} по {{ pagination.to }} из {{ pagination.total }} статей
        </div>
        <div class="flex space-x-2">
          <Link
            v-if="pagination.current_page > 1"
            :href="pagination.prev_page_url"
            class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
            preserve-scroll
          >
            Назад
          </Link>
          
          <template v-for="page in pagination.links">
            <Link
              v-if="page.url"
              :key="page.label"
              :href="page.url"
              class="px-3 py-2 rounded-lg border"
              :class="{
                'border-primary-500 bg-primary-50 text-primary-600': page.active,
                'border-gray-300 text-gray-700 hover:bg-gray-50': !page.active
              }"
              preserve-scroll
              v-html="page.label"
            />
            <span
              v-else:key="page.label"
              class="px-3 py-2 text-gray-500"
              v-html="page.label"
            />
          </template>
          
          <Link
            v-if="pagination.current_page < pagination.last_page"
            :href="pagination.next_page_url"
            class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
            preserve-scroll
          >
            Вперед
          </Link>
        </div>
      </nav>
    </div>

    <div v-if="isLoading" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center">
      <Spinner class="w-12 h-12 text-primary-600" />
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import ArticleCard from './ArticleCard.vue'
import { MagnifyingGlassIcon, NewspaperIcon } from '@heroicons/vue/24/outline'
import Spinner from './Spinner.vue'

const props = defineProps({
  articles: {
    type: Array,
    required: true
  },
  categories: {
    type: Array,
    required: true
  },
  pagination: {
    type: Object,
    required: true
  },
  filters: {
    type: Object,
    default: () => ({})
  }
})

const emit = defineEmits(['filter'])

const search = ref(props.filters.search || '')
const category = ref(props.filters.category || '')
const sort = ref(props.filters.sort || 'newest')
const isLoading = ref(false)

const handleSearch = debounce(() => {
  applyFilters()
}, 300)

const applyFilters = () => {
  isLoading.value = true
  const filters = {
    search: search.value,
    category: category.value,
    sort: sort.value
  }
  
  router.get(route('articles.index'), filters, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => {
      isLoading.value = false
    }
  })
}

const resetFilters = () => {
  search.value = ''
  category.value = ''
  sort.value = 'newest'
  applyFilters()
}

watch(() => props.filters, (newFilters) => {
  search.value = newFilters.search || ''
  category.value = newFilters.category || ''
  sort.value = newFilters.sort || 'newest'
}, { immediate: true })
</script>

<style scoped>
.card {
  @apply bg-white rounded-xl shadow-md p-6;
}

.form-input {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}

.btn {
  @apply px-4 py-2 rounded-lg font-medium transition-colors duration-200;
}

.btn-primary {
  @apply bg-primary-600 text-white hover:bg-primary-700;
}
</style>