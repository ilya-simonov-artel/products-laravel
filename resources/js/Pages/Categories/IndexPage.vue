<script setup lang="ts">
import axios from 'axios';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import type { Category } from '../../types';
import CategoryNode from '../../Components/CategoryNode.vue';

const categories = ref<Category[]>([]);
const error = ref<string | null>(null);

const load = async () => {
  error.value = null;
  try {
    categories.value = (await axios.get('/api/v1/categories')).data.data;
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка загрузки категорий';
    alert(error.value);
  }
};

const removeCategory = async (id: number) => {
  if (!window.confirm('Вы уверены, что хотите сделать это?')) return;
  error.value = null;
  try {
    await axios.delete(`/api/v1/categories/${id}`);
    await load();
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка удаления категории';
    alert(error.value);
  }
};

onMounted(load);
</script>

<template>
  <Head title="Категории" />

  <main class="mx-auto max-w-5xl px-4 py-8">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-semibold text-slate-900">Категории</h1>
      <Link href="/categories/create" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500">
        Добавить категорию
      </Link>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
      <ul class="space-y-4">
        <CategoryNode v-for="c in categories" :key="c.id" :category="c" :removeCategory="removeCategory" />
      </ul>
    </div>
  </main>
</template>
