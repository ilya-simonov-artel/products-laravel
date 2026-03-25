<script setup lang="ts">
import axios from 'axios';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import type { Category, PaginatedMeta, Product, ProductAggregates } from '../../types';
import Pagination from '../../Components/Pagination.vue';

const categories = ref<Category[]>([]);
const products = ref<Product[]>([]);
const filters = ref({ category_id: '', in_stock: '' });
const page = ref(1);
const meta = ref<PaginatedMeta>({ current_page: 1, last_page: 1, per_page: 10, total: 0 });
const aggregates = ref<ProductAggregates>({ in_stock_count: 0, in_stock_total_price: '0.00' });
const error = ref<string | null>(null);

const mainCategoryId = ref('');
const subCategoryId = ref('');

const subcategories = computed(() => {
  const main = categories.value.find(c => String(c.id) === mainCategoryId.value);
  return main?.children?.length ? main.children : [];
});

const fetchCategories = async () => {
  error.value = null;
  try {
    const { data } = await axios.get('/api/v1/categories');
    categories.value = data.data;
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка загрузки категорий';
    alert(error.value);
  }
};

const fetchProducts = async () => {
  error.value = null;
  try {
    const params: Record<string, string | number> = { page: page.value, per_page: 10 };
    if (filters.value.category_id) params.category_id = Number(filters.value.category_id);
    if (filters.value.in_stock !== '') params.in_stock = Number(filters.value.in_stock); // всегда 0 или 1

    const { data } = await axios.get('/api/v1/products', { params });
    products.value = data.data;
    meta.value = data.meta;
    aggregates.value = data.aggregates;
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка загрузки товаров';
    alert(error.value);
  }
};

const removeProduct = async (id: number) => {
  if (!window.confirm('Вы уверены, что хотите сделать это?')) return;
  error.value = null;
  try {
    await axios.delete(`/api/v1/products/${id}`);
    await fetchProducts();
  } catch (e: any) {
    error.value = e?.response?.data?.message || e?.message || 'Ошибка удаления товара';
    alert(error.value);
  }
};

const reload = async () => {
  page.value = 1;
  await fetchProducts();
};

const prev = async () => {
  if (page.value > 1) {
    page.value -= 1;
    await fetchProducts();
  }
};

const next = async () => {
  if (page.value < meta.value.last_page) {
    page.value += 1;
    await fetchProducts();
  }
};

const pages = computed(() => {
  const total = meta.value.last_page;
  const current = meta.value.current_page;
  const delta = 2; // сколько страниц показывать вокруг текущей
  const range = [];
  for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
    range.push(i);
  }
  if (range[0] > 1) {
    if (range[0] > 2) range.unshift('...');
    range.unshift(1);
  }
  if (range[range.length - 1] < total) {
    if (range[range.length - 1] < total - 1) range.push('...');
    range.push(total);
  }
  return range;
});

const goToPage = async (p: number) => {
  if (p < 1 || p > meta.value.last_page || p === page.value) return;
  page.value = p;
  await fetchProducts();
};

watch(mainCategoryId, () => {
  subCategoryId.value = '';
  filters.value.category_id = mainCategoryId.value;
});

watch(subCategoryId, () => {
  filters.value.category_id = subCategoryId.value || mainCategoryId.value;
});

onMounted(async () => {
  await fetchCategories();
  await fetchProducts();
});
</script>

<template>
  <Head title="Товары" />

  <main class="mx-auto max-w-6xl px-4 py-8">
    <div class="mb-4 flex items-center justify-between gap-3">
      <h1 class="text-2xl font-semibold text-slate-900">Товары</h1>
      <Link href="/products/create" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500">
        Добавить товар
      </Link>
    </div>

    <div class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-2">
      <select
        v-model="mainCategoryId"
        class="rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
        @change="reload"
      >
        <option value="">Все категории</option>
        <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
      </select>

      <select
        v-if="mainCategoryId && subcategories.length"
        v-model="subCategoryId"
        class="rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
        @change="reload"
      >
        <option value="">Все подкатегории</option>
        <option v-for="sc in subcategories" :key="sc.id" :value="String(sc.id)">{{ sc.name }}</option>
      </select>

      <select
        v-model="filters.in_stock"
        class="rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
        @change="reload"
      >
        <option value="">Любое наличие</option>
        <option value="1">В наличии</option>
        <option value="0">Нет в наличии</option>
      </select>

      <p class="md:col-span-2 text-sm text-slate-600">В наличии: <span class="font-semibold text-slate-900">{{ aggregates.in_stock_count }}</span> шт.; Сумма: <span class="font-semibold text-slate-900">{{ aggregates.in_stock_total_price }}</span></p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
          <tr>
            <th class="px-4 py-3">Название</th>
            <th class="px-4 py-3">Содержание</th>
            <th class="px-4 py-3">Цена</th>
            <th class="px-4 py-3">Категория</th>
            <th class="px-4 py-3">Наличие</th>
            <th class="px-4 py-3"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="p in products" :key="p.id" class="hover:bg-slate-50">
            <td class="px-4 py-3 font-medium text-slate-900">{{ p.name }}</td>
            <td class="px-4 py-3 text-slate-700">{{ p.content }}</td>
            <td class="px-4 py-3 text-slate-700">{{ p.price }}</td>
            <td class="px-4 py-3 text-slate-700">{{ p.category && p.category.name ? p.category.name : '' }}</td>
            <td class="px-4 py-3 text-slate-700">{{ p.in_stock ? 'Да' : 'Нет' }}</td>
            <td class="px-4 py-3">
              <div class="flex gap-2">
                <a :href="`/products/${p.id}/edit`" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-100">Ред.</a>
                <button class="rounded-md border border-red-200 px-3 py-1.5 text-red-600 hover:bg-red-50" @click="removeProduct(p.id)">Удал.</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mt-8 flex justify-center">
      <Pagination
        :meta="meta"
        @prev="prev"
        @next="next"
        @goToPage="goToPage"
        :pages="pages"
        :currentPage="meta.current_page"
      />
    </div>
  </main>
</template>
