<template>
  <div>
    <h1>{{ infoByLaravel }}</h1>
  </div>
</template>

<script setup>
  import { onMounted, ref } from 'vue'

  const infoByLaravel = ref('')

  onMounted(() => {
    fetch('http://localhost:5000/info-by-laravel')
      .then(response => response.text())
      .then(data => {
        infoByLaravel.value = data
      })
      .catch(error => {
        console.error('Error fetching data:', error)
      })
  })
</script>

<style scoped></style>
