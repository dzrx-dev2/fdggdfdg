<template>
  <div class="comment bg-gray-50 rounded-lg p-4" :class="{ 'ml-8': comment.depth > 0 }">
    <div class="flex items-start justify-between mb-3">
      <div class="flex items-center">
        <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center mr-3">
          <UserCircleIcon class="w-6 h-6 text-primary-600" />
        </div>

        <div>
          <h4 class="font-medium text-gray-900">{{ comment.author.name }}</h4>
          <div class="flex items-center text-sm text-gray-500">
            <CalendarIcon class="w-3 h-3 mr-1" />
            {{ formatDate(comment.created_at) }}
            <span v-if="comment.is_edited" class="ml-2 text-xs text-gray-400">
              (ред.)
            </span>
          </div>
        </div>
      </div>

      <div v-if="canEdit" class="flex items-center space-x-2">
        <button
          @click="toggleEdit"
          class="p-1 text-gray-500 hover:text-gray-700"
          :title="isEditing ? 'Отменить' : 'Редактировать'"
        >
          <PencilIcon class="w-4 h-4" />
        </button>
        <button
          @click="deleteComment"
          class="p-1 text-gray-500 hover:text-red-600"
          title="Удалить"
        >
          <TrashIcon class="w-4 h-4" />
        </button>
      </div>
    </div>

    <div v-if="isEditing" class="mb-3">
      <textarea
        v-model="editForm.content"
        rows="3"
        class="form-input"
        :class="{ 'border-red-500': editForm.errors.content }"
      ></textarea>
      <p v-if="editForm.errors.content" class="mt-1 text-sm text-red-600">
        {{ editForm.errors.content }}
      </p>
      <div class="mt-2 flex justify-end space-x-2">
        <button
          @click="cancelEdit"
          class="px-3 py-1 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          Отмена
        </button>
        <button
          @click="updateComment"
          class="px-3 py-1 text-sm rounded-lg bg-primary-600 text-white hover:bg-primary-700"
          :disabled="editForm.processing"
        >
          {{ editForm.processing ? 'Сохранение...' : 'Сохранить' }}
        </button>
      </div>
    </div>

    <div v-else>
      <p class="text-gray-700 whitespace-pre-wrap">{{ comment.content }}</p>
    </div>

    <div v-if="!isReplying && !isEditing" class="mt-3 flex items-center space-x-4">
      <button
        @click="toggleReply"
        class="text-sm text-primary-600 hover:text-primary-700 flex items-center"
      >
        <ChatBubbleLeftIcon class="w-4 h-4 mr-1" />
        Ответить
      </button>
    </div>

    <div v-if="isReplying" class="mt-4">
      <textarea
        v-model="replyForm.content"
        rows="3"
        class="form-input"
        :class="{ 'border-red-500': replyForm.errors.content }"
        placeholder="Напишите ваш ответ..."
      ></textarea>
      <p v-if="replyForm.errors.content" class="mt-1 text-sm text-red-600">
        {{ replyForm.errors.content }}
      </p>
      <div class="mt-2 flex justify-end space-x-2">
        <button
          @click="cancelReply"
          class="px-3 py-1 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          Отмена
        </button>
        <button
          @click="submitReply"
          class="px-3 py-1 text-sm rounded-lg bg-primary-600 text-white hover:bg-primary-700"
          :disabled="replyForm.processing"
        >
          {{ replyForm.processing ? 'Отправка...' : 'Отправить' }}
        </button>
      </div>
    </div>

    <div v-if="comment.replies && comment.replies.length > 0" class="mt-4 space-y-4">
      <CommentComponent
        v-for="reply in comment.replies"
        :key="reply.id"
        :comment="reply"
        :depth="comment.depth + 1"
        @deleted="$emit('deleted')"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import {
  UserCircleIcon,
  CalendarIcon,
  PencilIcon,
  TrashIcon,
  ChatBubbleLeftIcon,
  HeartIcon
} from '@heroicons/vue/24/outline'

const props = defineProps({
  comment: {
    type: Object,
    required: true
  },
  depth: {
    type: Number,
    default: 0
  }
})

const emit = defineEmits(['deleted'])

const isEditing = ref(false)
const isReplying = ref(false)

const editForm = useForm({
  content: props.comment.content
})

const replyForm = useForm({
  content: '',
  parent_id: props.comment.id
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  const now = new Date()
  const diffInHours = Math.floor((now - date) / (1000 * 60 * 60))
  
  if (diffInHours < 1) {
    return 'только что'
  } else if (diffInHours < 24) {
    return `${diffInHours} ч. назад`
  } else {
    return date.toLocaleDateString('ru-RU', {
      day: 'numeric',
      month: 'long',
      hour: '2-digit',
      minute: '2-digit'
    })
  }
}

const canEdit = computed(() => {
  const user = window.Laravel?.user
  return user && (user.id === props.comment.user_id || user.is_admin)
})

const toggleEdit = () => {
  isEditing.value = !isEditing.value
  if (isEditing.value) {
    editForm.content = props.comment.content
  }
}

const cancelEdit = () => {
  isEditing.value = false
  editForm.reset()
}

const updateComment = () => {
  editForm.put(route('comments.update', { comment: props.comment.id }), {
    preserveScroll: true,
    onSuccess: () => {
      isEditing.value = false
      emit('deleted')
    }
  })
}

const deleteComment = () => {
  if (confirm('Вы уверены, что хотите удалить этот комментарий?')) {
    useForm({}).delete(route('comments.destroy', { comment: props.comment.id }), {
      preserveScroll: true,
      onSuccess: () => emit('deleted')
    })
  }
}

const toggleReply = () => {
  isReplying.value = !isReplying.value
  if (!isReplying.value) {
    replyForm.reset()
  }
}

const cancelReply = () => {
  isReplying.value = false
  replyForm.reset()
}

const submitReply = () => {
  replyForm.post(route('comments.store', { article: props.comment.article_id }), {
    preserveScroll: true,
    onSuccess: () => {
      isReplying.value = false
      replyForm.reset()
      emit('deleted')
    }
  })
}
</script>

<style scoped>
.comment {
  transition: all 0.2s ease;
}

.comment:hover {
  @apply bg-gray-100;
}

.form-input {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent;
}
</style>