<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
  users: Object
})

const search = ref('')

// Filtrar usuarios por nombre, nick o email
const filteredUsers = computed(() => {
  if (!search.value.trim()) return props.users.data
  const term = search.value.toLowerCase()
  return props.users.data.filter(user =>
    user.name.toLowerCase().includes(term) ||
    user.surname.toLowerCase().includes(term) ||
    user.nick.toLowerCase().includes(term) ||
    user.email.toLowerCase().includes(term)
  )
})
</script>

<template>
  <Head title="Usuarios registrados" />

  <div class="py-12 bg-gray-100">
    <div class="mx-auto max-w-4xl px-4">
      <!-- Título + Buscador -->
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Usuarios registrados</h2>
        <input
          v-model="search"
          type="text"
          placeholder="Buscar perfil..."
          class="px-3 py-2 border rounded-md text-sm w-64 focus:outline-none focus:ring focus:border-blue-300"
        />
      </div>

      <!-- Lista de usuarios filtrados -->
      <div v-for="user in filteredUsers" :key="user.id" class="bg-white shadow-md rounded-lg p-4 mb-6">
        <div class="flex items-center gap-4">
          <img
            :src="user.image ? `/user/avatar/${user.image}` : '/uploads/users/default-user.png'"
            alt="Avatar"
            class="w-12 h-12 rounded-full object-cover"
          />
          <div>
            <p class="text-sm font-semibold text-gray-800">{{ user.name }} {{ user.surname }}</p>
            <p class="text-xs text-gray-500">@{{ user.nick }}</p>
            <p class="text-xs font-medium text-black-400">{{ user.email }}</p>
            <a
              :href="`/perfil/${user.id}`"
              class="inline-block mt-2 px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700"
            >
              Ver perfil
            </a>
          </div>
        </div>
      </div>

      <!-- Paginación (solo visible si no hay búsqueda activa) -->
      <div v-if="!search.trim()" class="mt-4 flex justify-between">
        <button v-if="users.prev_page_url" @click="$inertia.visit(users.prev_page_url)" class="btn btn-secondary">
          Anterior
        </button>
        <button v-if="users.next_page_url" @click="$inertia.visit(users.next_page_url)" class="btn btn-primary">
          Siguiente
        </button>
      </div>
    </div>
  </div>
</template>
