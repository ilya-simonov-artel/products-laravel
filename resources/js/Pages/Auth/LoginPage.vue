<script setup lang="ts">
import axios from 'axios';
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';

const email = ref('test@example.com');
const password = ref('password');
const error = ref('');

const login = async (): Promise<void> => {
  error.value = '';
  try {
    const response = await axios.post('/api/v1/login', { email: email.value, password: password.value });
    localStorage.setItem('access_token', response.data.access_token);
    window.location.href = '/products';
  } catch (e: any) {
    error.value = e.response?.data?.message ?? e?.message ?? 'Ошибка входа';
    alert(error.value);
  }
};
</script>

<template>
  <Head title="Вход" />

  <main class="mx-auto flex min-h-screen max-w-md items-center px-4 py-10">
    <section class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <h1 class="text-2xl font-semibold text-slate-900">Вход</h1>
      <p class="mt-1 text-sm text-slate-500">Авторизуйтесь для управления товарами и категориями.</p>

      <p v-if="error" class="mt-4 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ error }}</p>

      <div class="mt-5 space-y-4">
        <label class="block text-sm font-medium text-slate-700">
          Email
          <input
            v-model="email"
            placeholder="Email"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
        </label>

        <label class="block text-sm font-medium text-slate-700">
          Password
          <input
            v-model="password"
            type="password"
            placeholder="Password"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
          >
        </label>
      </div>

      <button
        class="mt-6 w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-medium text-white transition hover:bg-indigo-500"
        @click="login"
      >
        Войти
      </button>
    </section>
  </main>
</template>
