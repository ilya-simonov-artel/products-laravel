<script setup lang="ts">
import type { Category } from '../types';

defineProps<{
  category: Category;
  removeCategory: (id: number) => void;
}>();
</script>

<template>
  <li class="rounded-lg border border-slate-200 p-4 mt-2">
    <div class="flex items-start justify-between gap-3">
      <div>
        <p class="font-medium text-slate-900">{{ category.name }}</p>
        <ul v-if="category.children && category.children.length" class="mt-2 space-y-1 text-sm text-slate-600">
          <CategoryNode v-for="child in category.children" :key="child.id" :category="child" :removeCategory="removeCategory" />
        </ul>
      </div>
      <div class="flex items-center gap-2 text-sm">
        <a :href="`/categories/${category.id}/edit`" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-100">
          Ред.
        </a>
        <button class="rounded-md border border-red-200 px-3 py-1.5 text-red-600 hover:bg-red-50" @click="removeCategory(category.id)">
          Удал.
        </button>
      </div>
    </div>
  </li>
</template>

