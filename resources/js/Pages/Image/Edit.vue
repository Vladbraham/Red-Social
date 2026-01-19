<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

const props = defineProps({ image: Object })

const form = useForm({
    description: props.image.description,
    image_path: null
})


const submit = () => {
    const data = new FormData()
    data.append('description', form.description)
    if (form.image_path) {
        data.append('image_path', form.image_path)
    }
console.log('Archivo seleccionado:', form.image_path)

   form.post(`/image/${props.image.id}`, {
    preserveScroll: true,
    forceFormData: true,
    onSuccess: () => alert('Imagen actualizada correctamente'),
  })

}




</script>

<template>

    <Head title="Editar imagen" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Editar publicación</h2>
        </template>

        <div class="max-w-xl mx-auto mt-6 bg-white p-6 rounded shadow">
            <form @submit.prevent="submit" enctype="multipart/form-data">


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Imagen actual</label>
                    <img :src="`/uploads/images/${image.image_path}`" alt="Imagen actual"
                        class="max-w-full h-64 object-contain rounded border" />
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Cambiar imagen</label>
                    <input type="file" accept="image/*" @change="e => form.image_path = e.target.files[0]"
                        class="mt-1 block w-full" />

                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="description" v-model="form.description" class="w-full border rounded p-2"></textarea>
                </div>


                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Guardar cambios
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
