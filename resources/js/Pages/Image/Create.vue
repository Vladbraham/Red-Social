<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const form = useForm({
  description: '',
  image_path: null,
})

const previewUrl = ref(null)

function handleFile(e) {
  const file = e.target.files[0]
  form.image_path = file
  previewUrl.value = file ? URL.createObjectURL(file) : null
}

function submit() {
  form.post(route('image.save'), {
    onSuccess: () => {
      previewUrl.value = null // Limpia la vista previa después de subir
    },
  })
}
</script>

<template>
  <div class="max-w-xl mx-auto mt-10 bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Nueva publicación</h2>

    <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">
      <!-- Imagen -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Imagen</label>
        <input
          type="file"
          @change="handleFile"
          accept="image/*"
          class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700"
        />
        <span v-if="form.errors.image_path" class="text-red-500 text-sm mt-1 block">{{ form.errors.image_path }}</span>

        <!-- Vista previa -->
        <div v-if="previewUrl" class="mt-4">
          <p class="text-sm text-gray-600 mb-2">Vista previa:</p>
          <img :src="previewUrl" alt="Vista previa" class="max-h-64 rounded border" />
        </div>
      </div>

      <!-- Descripción -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
        <input
          v-model="form.description"
          type="text"
          placeholder="Escribe una descripción..."
          class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2"
        />
        <span v-if="form.errors.description" class="text-red-500 text-sm mt-1 block">{{ form.errors.description }}</span>
      </div>

      <!-- Botón -->
      <div class="text-right">
        <button
          type="submit"
          class="bg-blue-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-blue-700 transition duration-200"
        >
          Subir imagen
        </button>
      </div>
    </form>
  </div>
</template>
