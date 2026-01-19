<!-- Avatar.vue -->
<script setup>
defineProps({
  src: String,
})
</script>

<template>
  <img :src="src" class="avatar" alt="Avatar" />
</template>

<style scoped>
.avatar {
  width: 48px;
  height: 48px;
  border-radius: 9999px;
  object-fit: cover;
}
</style>
