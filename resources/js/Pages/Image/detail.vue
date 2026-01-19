<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { usePage } from '@inertiajs/vue3'

const newComment = ref('')
const { image } = defineProps({
    image: Object
})



const submitComment = async () => {
    const response = await axios.post('/comment/save', {
        image_id: image.id,
        content: newComment.value.trim()
    })

    comments.value.push(response.data.comment)
    image.comments_count = response.data.comments_count
    newComment.value = ''

}

const currentUser = usePage().props.auth.user




const comments = ref(image.comments || [])




const likedImages = ref([])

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

const timeAgo = (date) => {
    const now = new Date()
    const past = new Date(date)
    const diffMs = now - past
    const seconds = Math.floor(diffMs / 1000)
    const minutes = Math.floor(seconds / 60)
    const hours = Math.floor(minutes / 60)
    const days = Math.floor(hours / 24)
    if (seconds < 60) return 'hace unos segundos'
    if (minutes < 60) return `hace ${minutes} minuto${minutes > 1 ? 's' : ''}`
    if (hours < 24) return `hace ${hours} hora${hours > 1 ? 's' : ''}`
    if (days < 30) return `hace ${days} día${days > 1 ? 's' : ''}`
    const months = Math.floor(days / 30)
    if (months < 12) return `hace ${months} mes${months > 1 ? 'es' : ''}`
    const years = Math.floor(months / 12)
    return `hace ${years} año${years > 1 ? 's' : ''}`
}
const deleteComment = async (commentId) => {
    if (!confirm('¿Estás seguro de que quieres eliminar este comentario?')) return

    try {
        const response = await axios.delete(`/comment/${commentId}`)
        comments.value = comments.value.filter(c => c.id !== commentId)
        image.comments_count = response.data.comments_count
    } catch (error) {
        console.error('Error al eliminar el comentario:', error)
    }
}
const deleteImage = async (imageId) => {
    if (!confirm('¿Estás seguro de que quieres eliminar esta publicación?')) return

    try {
        await axios.delete(`/image/${imageId}`)
        window.location.href = '/dashboard' // Redirige al inicio después de eliminar
    } catch (error) {
        console.error('Error al eliminar la imagen:', error)
        alert('Hubo un problema al eliminar la publicación.')
    }
}


</script>

<template>

    <Head title="Detalle de la imagen" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Comentarios
            </h2>
        </template>

        <div class="py-12 bg-gray-100">
            <div class="mx-auto max-w-6xl px-4 flex gap-6 flex-col md:flex-row">
                <div class="w-full md:w-1/2">

                    <div class="bg-white shadow-md rounded-lg p-4 mb-6">
                        <!-- Cabecera del usuario -->
                        <div class="flex items-center mb-3">
                            <img v-if="image?.user" :src="image.user.image
                                ? `/uploads/users/${image.user.image}`
                                : `/uploads/users/default-user.png`" alt="Avatar del usuario"
                                class="w-10 h-10 rounded-full object-cover mr-3" />

                            <div>
                                <p v-if="image?.user" class="text-sm font-semibold text-gray-800">@{{ image.user.nick }}
                                </p>

                                <p class="text-xs text-gray-500">{{ timeAgo(image.created_at) }}</p>
                            </div>
                        </div>
                        <!-- Descripción -->
                        <p class="text-gray-700 text-sm mb-2">{{ image.description }}</p>
                        <!-- Imagen -->
                        <div class="mb-3">
                            <img :src="`/uploads/images/${image.image_path}?${Date.now()}`"
                                class="max-w-full max-h-96 object-contain mx-auto rounded-lg" />
                        </div>



                        <!-- Acciones -->
                      <div class="flex flex-wrap justify-between items-center gap-4 text-sm text-gray-600 border-t pt-3">
  <!-- Likes -->
  <div class="flex items-center gap-1">
    <img :src="hasLiked(image.id) ? '/img/heart-red.png' : '/img/heart-black.png'"
         class="w-4 h-4 cursor-pointer" alt="Me gusta" @click="toggleLike(image.id)">
    <span>{{ image.likes_count }}</span>
  </div>

  <!-- Comentarios -->
  <div class="flex items-center gap-1">
    <span>{{ image.comments_count }}</span>
    <span>Comentario{{ image.comments_count !== 1 ? 's' : '' }}</span>
  </div>

  <!-- Acciones del autor -->
  <template v-if="image.user.id === currentUser.id">
    <div class="flex items-center gap-4">
      <a :href="`/image/${image.id}/edit`" class="text-blue-600 hover:underline">Actualizar</a>
      <button @click="deleteImage(image.id)" class="text-red-600 hover:underline">Eliminar</button>
    </div>
  </template>
</div>


                    </div>
                </div>
                <div class="w-full md:w-1/2">

                    <!-- Comentarios -->
                    <div class="bg-white shadow-md rounded-lg p-4 mb-6">
                        <!-- Formulario para comentar -->
                        <form @submit.prevent="submitComment" class="flex gap-3 items-start mb-6">
                            <img :src="currentUser.image ? `/uploads/users/${currentUser.image}` : '/uploads/users/default-user.png'"
                                alt="Tu avatar" class="w-8 h-8 rounded-full object-cover mt-1" />
                            <div class="flex-1">
                                <textarea v-model="newComment" rows="2" placeholder="Escribe un comentario..."
                                    class="w-full border rounded p-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                                <button type="submit"
                                    class="mt-2 bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 float-right">
                                    Comentar
                                </button>
                            </div>
                        </form>

                        <!-- Lista de comentarios -->
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Comentarios recientes</h3>
                        <div v-if="comments.length" class="overflow-y-auto max-h-[265px] pr-2">
                            <div v-for="(comment, index) in comments" :key="index" class="flex gap-3 mb-4">
                                <img v-if="comment.user"
                                    :src="comment.user.image ? `/uploads/users/${comment.user.image}` : '/uploads/users/default-user.png'"
                                    alt="Avatar del usuario" class="w-8 h-8 rounded-full object-cover mt-1" />

                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p v-if="comment.user" class="text-sm text-gray-800 font-semibold">@{{
                                                comment.user.nick
                                                }}</p>
                                            <p class="text-xs text-gray-500">{{ timeAgo(comment.created_at) }}</p>
                                            <p class="text-sm text-gray-700 mt-1">{{ comment.content }}</p>
                                        </div>

                                        <template
                                            v-if="comment.user && (comment.user.id === currentUser.id || image.user.id === currentUser.id)">
                                            <button @click="deleteComment(comment.id)"
                                                class="text-red-600 text-xs hover:underline ml-4">
                                                Eliminar
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div v-else class="text-sm text-gray-500">Aún no hay comentarios.</div>
                    </div>
                </div>



            </div>

        </div>
    </AuthenticatedLayout>
</template>
