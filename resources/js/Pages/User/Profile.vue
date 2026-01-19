<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
    user: Object,
    images: Array
})

const likedImages = ref([])
const selectedImage = ref(null)

onMounted(async () => {
    try {
        const response = await axios.get('/user/likes')
        likedImages.value = response.data
    } catch (error) {
        console.error('Error al obtener likes:', error)
    }
})

const hasLiked = (imageId) => likedImages.value.includes(imageId)

const toggleLike = async (imageId) => {
    try {
        const image = props.images.find(img => img.id === imageId)

        if (hasLiked(imageId)) {
            await axios.get(`/dislike/${imageId}`)
            likedImages.value = likedImages.value.filter(id => id !== imageId)
            image.likes_count--
        } else {
            await axios.post(`/like/${imageId}`)
            likedImages.value.push(imageId)
            image.likes_count++
        }
    } catch (error) {
        console.error('Error al cambiar el estado del like:', error)
    }
}


</script>

<template>

    <Head :title="`Perfil de ${user.name}`" />

    <div class="py-12 bg-gray-100">
        <div class="mx-auto max-w-2xl px-4 bg-white shadow-md rounded-lg p-6">
            <!-- Datos del usuario -->
            <div class="flex items-center gap-4 mb-6">
                <img :src="user.image ? `/user/avatar/${user.image}` : '/uploads/users/default-user.png'" alt="Avatar"
                    class="w-16 h-16 rounded-full object-cover" />
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ user.name }} {{ user.surname }}</h2>
                    <p class="text-sm text-gray-500">@{{ user.nick }}</p>
                    <p class="text-sm text-gray-400">{{ user.email }}</p>
                </div>
            </div>

           

            <!-- Imágenes del usuario -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Publicaciones</h3>

            <div v-if="images.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="image in images" :key="image.id"
                    class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                    <!-- Miniatura cuadrada -->
                    <div class="w-full bg-gray-100 flex items-center justify-center aspect-[4/5] overflow-hidden cursor-pointer"
                        @click="openModal(image)">
                        <img :src="`/uploads/images/${image.image_path}`" alt="Imagen subida"
                            class="max-h-full max-w-full object-contain" />
                    </div>



                    <div class="p-4 flex flex-col justify-between flex-grow">
                        <p class="text-sm text-gray-700 mb-2">{{ image.description }}</p>

                        <div class="flex justify-between items-center text-xs text-gray-500 border-t pt-2">
                            <div class="likes flex items-center gap-1">
                                <img :src="hasLiked(image.id) ? '/img/heart-red.png' : '/img/heart-black.png'"
                                    class="btn-like w-4 h-3 cursor-pointer" alt="Me gusta"
                                    @click="toggleLike(image.id)" />
                                <span>
                                    {{ image.likes_count }}
                                    {{ image.likes_count === 1 ? 'Like' : 'Likes' }}
                                </span>
                            </div>

                            <div class="comments flex items-center gap-1">
                                <a :href="`/image/${image.id}`" class="hover:underline">
                                    {{ image.comments_count }}
                                    {{ image.comments_count === 1 ? 'Comentario' : 'Comentarios' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-sm text-gray-500">Este usuario no ha subido imágenes todavía.</div>
        </div>
    </div>
</template>
