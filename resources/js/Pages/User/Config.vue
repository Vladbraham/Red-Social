<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { ref } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const { props } = usePage()
const user = props.auth.user
const flash = props.flash || {}
const showModal = ref(false)
const previewUrl = ref(null)

const form = useForm({
  name: user.name,
  surname: user.surname,
  nick: user.nick,
  email: user.email,
  image_path: null,
})

function handleFile(e) {
  const file = e.target.files[0]
  form.image_path = file
  previewUrl.value = file ? URL.createObjectURL(file) : null
}

function submit() {
  form.post(route('user.update'), {
    preserveScroll: true,
    onSuccess: () => {
      
      showModal.value = true
      previewUrl.value = null // Limpia la vista previa después de guardar
      setTimeout(() => {
        location.reload()
      }, 1500)
    },
  })
}
</script>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
<template>
  <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div v-if="flash.message" class="mb-4 text-green-600 font-semibold">
        {{ flash.message }}
      </div>
      <transition name="fade">
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
          <div class="bg-white p-6 rounded shadow-lg text-center max-w-sm w-full">
            <h2 class="text-lg font-semibold mb-2">✅ ¡Actualización exitosa!</h2>
            <p class="text-gray-700 mb-4">Tus datos se han guardado correctamente.</p>
            <button @click="showModal = false" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
              Cerrar
            </button>
          </div>
        </div>
      </transition>


      <div class="bg-white shadow sm:rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-6">Configuración de mi cuenta</h2>

        <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">
          <!-- Nombre -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Nombre</label>
            <input v-model="form.name" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
              required autofocus />
            <span v-if="form.errors.name" class="text-red-600 text-sm">{{ form.errors.name }}</span>
          </div>

          <!-- Apellido -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Apellido</label>
            <input v-model="form.surname" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
              required />
            <span v-if="form.errors.surname" class="text-red-600 text-sm">{{ form.errors.surname }}</span>
          </div>

          <!-- Nick -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Nick</label>
            <input v-model="form.nick" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
              required />
            <span v-if="form.errors.nick" class="text-red-600 text-sm">{{ form.errors.nick }}</span>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input v-model="form.email" type="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
              required />
            <span v-if="form.errors.email" class="text-red-600 text-sm">{{ form.errors.email }}</span>
          </div>

          <!-- Avatar -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Avatar</label>
            <div class="flex items-center space-x-4 mt-2">
              <!-- Avatar actual -->
              <img v-if="user.image" :src="route('user.avatar', { filename: user.image })"
                class="w-12 h-12 rounded-full object-cover" alt="Avatar actual" />

              <!-- Vista previa del nuevo avatar -->
              <img v-if="previewUrl" :src="previewUrl" class="w-12 h-12 rounded-full object-cover ring-2 ring-blue-500"
                alt="Vista previa" />

              <input type="file" @change="handleFile" accept="image/*" class="block w-full text-sm text-gray-500" />
            </div>
            <span v-if="form.errors.image_path" class="text-red-600 text-sm">{{ form.errors.image_path }}</span>
          </div>


          <!-- Botón -->
          <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
              Guardar cambios
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
