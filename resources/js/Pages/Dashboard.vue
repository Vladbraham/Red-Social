<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios'
import { ref, onMounted } from 'vue'

// Función para enviar el "like"
onMounted(async () => {
    try {
        const response = await axios.get('/user/likes')
        likedImages.value = response.data
    } catch (error) {
        console.error('Error al obtener likes:', error)
    }
})


const props = defineProps({
    images: Array
});

const likedImages = ref([])

console.log(props.images);

// definimos los timers de cuando se suben las fotos, la fecha
const timeAgo = (date) => {
    const now = new Date();
    const past = new Date(date);
    const diffMs = now - past;

    const seconds = Math.floor(diffMs / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) return 'hace unos segundos';
    if (minutes < 60) return `hace ${minutes} minuto${minutes > 1 ? 's' : ''}`;
    if (hours < 24) return `hace ${hours} hora${hours > 1 ? 's' : ''}`;
    if (days < 30) return `hace ${days} día${days > 1 ? 's' : ''}`;

    const months = Math.floor(days / 30);
    if (months < 12) return `hace ${months} mes${months > 1 ? 'es' : ''}`;

    const years = Math.floor(months / 12);
    return `hace ${years} año${years > 1 ? 's' : ''}`;
};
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



const hasLiked = (imageId) => {
    return likedImages.value.includes(imageId)
}


</script>

<style scoped>
.container-avatar {
    margin-bottom: 10px;
}

.data-user {
    margin-top: 10px;
}

.nickname {
    font-style: italic;
}
</style>
<template>


    <Head title="Dashboard" />

    <AuthenticatedLayout>
      Set-ExecutionPolicy RemoteSigned

        <div class="py-12 bg-gray-100">
            <div class="mx-auto max-w-2xl px-4">
                <div v-for="image in images" :key="image.id" class="bg-white shadow-md rounded-lg p-4 mb-6">



                    <!-- Cabecera del usuario -->
                    <div class="flex items-center mb-3">
                        <img :src="image.user.image
                            ? `/uploads/users/${image.user.image}`
                            : `/uploads/users/default-user.png`" alt="Avatar del usuario"
                            class="w-10 h-10 rounded-full object-cover mr-3" />

                        <div>
                            <p class="text-sm font-semibold text-gray-800">@{{ image.user.nick }}</p>
                            <p class="text-xs text-gray-500">{{ timeAgo(image.created_at) }}</p>

                        </div>
                    </div>
                       <!-- Descripción -->
                    <p class="text-gray-700 text-sm mb-2">{{ image.description }}</p>

                    <!-- Imagen -->
                    <div class="mb-3">
                        <img :src="`/uploads/images/${image.image_path}`" alt="Imagen subida"
                            class="max-w-full max-h-96 object-contain mx-auto rounded-lg" />

                    </div>


                 

                    <!-- Acciones simuladas -->
                    <div class="flex gap-10 text-xs text-gray-500 border-t pt-2">

                        <div class="likes flex items-center gap-1">
                            <img :src="hasLiked(image.id) ? '/img/heart-red.png' : '/img/heart-black.png'"
                                class="btn-like" alt="Me gusta" @click="toggleLike(image.id)">
                            <span class="text-xs text-gray-500">{{ image.likes_count }} </span>
                        </div>
                        <div class="comments flex items-center gap-1 text-xs text-gray-500">
                            <a :href="`/image/${image.id}`" class="hover:underline">
                                {{ image.comments_count }} Comentario{{ image.comments_count !== 1 ? 's' : '' }}
                            </a>

                        </div>




                        <!--<button class="hover:text-blue-500">↪️ Compartir</button>-->
                    </div>

                </div>
            </div>
        </div>



    </AuthenticatedLayout>
</template>
