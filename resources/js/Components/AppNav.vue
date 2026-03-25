<script setup lang="ts">

import axios from 'axios';
import { Link } from '@inertiajs/vue3';

defineProps<{ showLogout?: boolean }>();

const logout = async () => {
  await axios.post('/api/v1/logout');
  localStorage.removeItem('access_token');
  window.location.href = '/login';
};
</script>

<template>
  <nav class="mb-6 flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
    <div class="flex items-center gap-2 text-sm font-medium text-slate-700">
      <Link href="/products" class="rounded-md px-3 py-1.5 transition hover:bg-slate-100 hover:text-slate-900">Товары</Link>
      <Link href="/categories" class="rounded-md px-3 py-1.5 transition hover:bg-slate-100 hover:text-slate-900">Категории</Link>
    </div>

    <button
      v-if="showLogout"
      class="rounded-md bg-slate-900 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-slate-700"
      @click="logout"
    >
      Выйти
    </button>
  </nav>
</template>
