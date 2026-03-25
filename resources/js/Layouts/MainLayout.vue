<script setup lang="ts">
import { computed } from 'vue';
import AppNav from '../Components/AppNav.vue';

const isAuthenticated = computed(() => Boolean(localStorage.getItem('access_token')));
</script>

<template>
  <div>
    <AppNav
        v-if="isAuthenticated"
        :show-logout="isAuthenticated"
    />
    <slot />
  </div>
</template>
