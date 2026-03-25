<script setup lang="ts">
const props = defineProps<{
  meta: { current_page: number; last_page: number };
  pages: (number | string)[];
  currentPage: number;
}>();

defineEmits(['prev', 'next', 'goToPage']);
</script>

<template>
  <nav class="inline-flex items-center gap-0 select-none shadow-sm rounded-lg overflow-hidden border border-slate-200 bg-white">
    <button
      :disabled="meta.current_page <= 1"
      class="h-10 w-10 flex items-center justify-center text-slate-500 transition-colors font-medium bg-white hover:bg-slate-50 hover:text-indigo-600 disabled:text-slate-300 disabled:bg-white disabled:cursor-not-allowed border-0 border-r border-slate-200 first:rounded-l-lg"
      @click="$emit('prev')"
      aria-label="Назад"
    >
      <span aria-hidden="true">←</span>
    </button>
    <template v-for="(p, idx) in pages">
      <button
        v-if="p !== '...'"
        :key="p"
        :disabled="p === meta.current_page"
        @click="$emit('goToPage', p)"
        class="h-10 w-10 flex items-center justify-center border-0 border-r border-slate-200 text-slate-700 font-medium transition-colors
          hover:bg-indigo-50 hover:text-indigo-600
          focus:z-10 focus:outline-none focus:ring-2 focus:ring-indigo-400
          disabled:bg-indigo-600 disabled:text-white disabled:shadow-md disabled:cursor-default
          "
        :class="{
          'bg-indigo-600 text-white shadow-md': p === meta.current_page,
          'rounded-none': true,
        }"
        aria-current="page"
      >{{ p }}</button>
      <span
        v-else
        :key="'ellipsis-' + idx"
        class="h-10 w-10 flex items-center justify-center text-slate-400 select-none bg-white border-0 border-r border-slate-200 cursor-default"
      >…</span>
    </template>
    <button
      :disabled="meta.current_page >= meta.last_page"
      class="h-10 w-10 flex items-center justify-center text-slate-500 transition-colors font-medium bg-white hover:bg-slate-50 hover:text-indigo-600 disabled:text-slate-300 disabled:bg-white disabled:cursor-not-allowed border-0 last:rounded-r-lg"
      @click="$emit('next')"
      aria-label="Вперёд"
    >
      <span aria-hidden="true">→</span>
    </button>
  </nav>
</template>
