<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'


defineOptions({ layout: AuthenticatedLayout })

defineProps({
    images: Array
})
</script>

<template>

    <Head title="Mis favoritas" />

    <div class="py-12 bg-gray-100">
        <div class="mx-auto max-w-4xl px-4">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Publicaciones favoritas</h2>

            <div v-if="images.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="image in images" :key="image.id"
                    class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                    <Link :href="`/image/${image.id}`"
                        class="block w-full bg-white-100 flex items-center justify-center aspect-[4/5] overflow-hidden hover:opacity-90 transition">
                    <img :src="`/uploads/images/${image.image_path}`" alt="Imagen subida"
                        class="max-h-full max-w-full object-contain" />
                    </Link>


                    <div class="p-4 flex flex-col justify-between flex-grow">
                        <p class="text-sm text-gray-700 mb-2">{{ image.description }}</p>
                        <p class="text-xs text-gray-500">Subida por: {{ image.user.name }}</p>
                    </div>
                </div>
            </div>

            <div v-else class="text-sm text-gray-500">Aún no has marcado ninguna imagen como favorita.</div>
        </div>
    </div>
</template>
