<script setup lang="ts">
import axios from 'axios';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import type { Category } from '../../types';

const props = defineProps<{ categoryId: number | null }>();

const categories = ref<Category[]>([]);
const form = ref({ name: '', parent_id: '' });
const error = ref<string | null>(null);

const load = async () => {
  error.value = null;
  try {
    categories.value = (await axios.get('/api/v1/categories')).data.data;

    if (props.categoryId) {
      const c = (await axios.get(`/api/v1/categories/${props.categoryId}`)).data.data;
      form.value = { name: c.name, parent_id: c.parent_id ? String(c.parent_id) : '' };
    }
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка загрузки данных';
    alert(error.value);
  }
};

const save = async () => {
  error.value = null;
  try {
    const payload = { name: form.value.name, parent_id: form.value.parent_id ? Number(form.value.parent_id) : null };
    if (props.categoryId) await axios.put(`/api/v1/categories/${props.categoryId}`, payload);
    else await axios.post('/api/v1/categories', payload);
    window.location.href = '/categories';
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка сохранения категории';
    alert(error.value);
  }
};

onMounted(load);
</script>

<template>
  <Head :title="categoryId ? 'Редактирование категории' : 'Создание категории'" />

  <main class="mx-auto max-w-2xl px-4 py-8">
    <Link href="/categories" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">← Категории</Link>

    <section class="mt-3 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
      <h1 class="text-2xl font-semibold text-slate-900">{{ categoryId ? 'Редактирование категории' : 'Создание категории' }}</h1>

      <div class="mt-5 space-y-4">
        <label class="block text-sm font-medium text-slate-700">
          Название
          <input
            v-model="form.name"
            placeholder="Название"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
        </label>

        <label class="block text-sm font-medium text-slate-700">
          Родительская категория
          <select
            v-model="form.parent_id"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
            <option value="">Без родителя</option>
            <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
          </select>
        </label>
      </div>

      <button class="mt-6 rounded-lg bg-indigo-600 px-4 py-2.5 font-medium text-white transition hover:bg-indigo-500" @click="save">
        Сохранить
      </button>
    </section>
  </main>
</template>
