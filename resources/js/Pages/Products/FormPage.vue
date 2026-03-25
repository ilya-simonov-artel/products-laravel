<script setup lang="ts">
import axios from 'axios';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import type { Category } from '../../types';

const props = defineProps<{ productId: number | null }>();

const categories = ref<Category[]>([]);
const form = ref({ name: '', content: '', price: '0.00', category_id: '', in_stock: true });
const error = ref<string | null>(null);
const mainCategoryId = ref('');

const subcategories = computed(() => {
  const main = categories.value.find(c => String(c.id) === mainCategoryId.value);
  return main?.children?.length ? main.children : [];
});

const load = async () => {
  error.value = null;
  try {
    categories.value = (await axios.get('/api/v1/categories')).data.data;

    if (props.productId) {
      const p = (await axios.get(`/api/v1/products/${props.productId}`)).data.data;
      form.value = {
        name: p.name,
        content: p.content,
        price: p.price,
        category_id: String(p.category?.id ?? ''),
        in_stock: p.in_stock,
      };
    }
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка загрузки данных';
    alert(error.value);
  }
};

onMounted(async () => {
  await load();
  // Если редактирование, выставить mainCategoryId и подкатегорию
  if (props.productId && form.value.category_id) {
    // Найти, есть ли категория среди подкатегорий
    let found = false;
    for (const cat of categories.value) {
      if (String(cat.id) === form.value.category_id) {
        mainCategoryId.value = String(cat.id);
        found = true;
        break;
      }
      if (cat.children) {
        for (const sub of cat.children) {
          if (String(sub.id) === form.value.category_id) {
            mainCategoryId.value = String(cat.id);
            form.value.category_id = String(sub.id);
            found = true;
            break;
          }
        }
      }
      if (found) break;
    }
    if (!found) mainCategoryId.value = '';
  }
});

function onMainCategoryChange() {
  // Сбросить подкатегорию при смене основной
  form.value.category_id = '';
}

const save = async () => {
  error.value = null;
  try {
    // Если выбрана подкатегория — отправлять её, иначе — основную
    const category_id = form.value.category_id || mainCategoryId.value;
    const payload = { ...form.value, category_id: Number(category_id) };
    if (props.productId) await axios.put(`/api/v1/products/${props.productId}`, payload);
    else await axios.post('/api/v1/products', payload);
    window.location.href = '/products';
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка сохранения товара';
    alert(error.value);
  }
};

onMounted(load);
</script>

<template>
  <Head :title="productId ? 'Редактирование товара' : 'Создание товара'" />

  <main class="mx-auto max-w-2xl px-4 py-8">
    <Link href="/products" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">← Товары</Link>

    <section class="mt-3 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
      <h1 class="text-2xl font-semibold text-slate-900">{{ productId ? 'Редактирование товара' : 'Создание товара' }}</h1>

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
          Содержание
          <textarea
            v-model="form.content"
            placeholder="Содержание"
            class="mt-1 min-h-28 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          />
        </label>

        <label class="block text-sm font-medium text-slate-700">
          Цена
          <input
            v-model="form.price"
            type="number"
            step="0.01"
            placeholder="Цена"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
        </label>

        <label class="block text-sm font-medium text-slate-700">
          Категория
          <select
            v-model="mainCategoryId"
            @change="onMainCategoryChange"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
            <option value="">Выберите категорию</option>
            <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
          </select>
        </label>
        <label v-if="subcategories.length" class="block text-sm font-medium text-slate-700">
          Подкатегория
          <select
            v-model="form.category_id"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
            <option value="">Выберите подкатегорию</option>
            <option v-for="sub in subcategories" :key="sub.id" :value="String(sub.id)">{{ sub.name }}</option>
          </select>
        </label>
        <label v-else class="hidden"></label>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
          <input v-model="form.in_stock" type="checkbox" class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
          В наличии
        </label>
      </div>

      <button class="mt-6 rounded-lg bg-indigo-600 px-4 py-2.5 font-medium text-white transition hover:bg-indigo-500" @click="save">
        Сохранить
      </button>
    </section>
  </main>
</template>
