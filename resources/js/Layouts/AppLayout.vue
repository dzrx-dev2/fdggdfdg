<template>
  <div>
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <Link :href="route('home')" class="flex items-center">
              <span class="text-2xl font-bold text-primary-600">MyBlog</span>
            </Link>
            
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <Link 
                :href="route('home')" 
                class="nav-link"
                :class="{ 'active': $page.url === '/' }"
              >
                Главная
              </Link>
              <Link 
                :href="route('articles.index')" 
                class="nav-link"
                :class="{ 'active': $page.url.startsWith('/articles') }"
              >
                Статьи
              </Link>
              <Link 
                v-if="$page.props.auth.user"
                :href="route('articles.create')" 
                class="nav-link"
                :class="{ 'active': $page.url === '/articles/create' }"
              >
                Новая статья
              </Link>
            </div>
          </div>

          <div class="flex items-center space-x-4">
            <div v-if="$page.props.auth.user" class="flex items-center space-x-3">
              <span class="text-sm text-gray-700">
                Привет, {{ $page.props.auth.user.name }}!
              </span>
              <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="btn btn-secondary"
              >
                Выйти
              </Link>
            </div>
            <div v-else class="flex items-center space-x-3">
              <Link 
                :href="route('login')" 
                class="btn btn-secondary"
              >
                Войти
              </Link>
              <Link 
                :href="route('register')" 
                class="btn btn-primary"
              >
                Регистрация
              </Link>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <div v-if="$page.props.flash.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3">
      {{ $page.props.flash.success }}
    </div>
    
    <div v-if="$page.props.flash.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3">
      {{ $page.props.flash.error }}
    </div>

    <main class="min-h-screen bg-gray-50">
      <slot />
    </main>

    <footer class="bg-white border-t border-gray-200">
      <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<style scoped>
.nav-link {
  @apply inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 
         hover:text-gray-700 hover:border-gray-300 border-b-2 
         border-transparent transition-colors duration-200;
}

.nav-link.active {
  @apply border-primary-500 text-gray-900;
}

.btn {
  @apply px-4 py-2 rounded-lg font-medium transition-colors duration-200;
}

.btn-primary {
  @apply bg-primary-600 text-white hover:bg-primary-700;
}

.btn-secondary {
  @apply bg-gray-200 text-gray-800 hover:bg-gray-300;
}
</style>