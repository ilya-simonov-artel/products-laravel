import './bootstrap';
import '../css/app.css';
import { createApp, h, type Component } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import MainLayout from './Layouts/MainLayout.vue';

// eslint-disable-next-line @typescript-eslint/ban-types
 type PageComponent = Component & { layout?: Component | ((page: Component) => Component) };

createInertiaApp({
  resolve: async name => {
    const pages = import.meta.glob('./Pages/**/*.vue') as Record<string, () => Promise<{ default: PageComponent }>>;
    const page = await pages[`./Pages/${name}.vue`]();
    page.default.layout = page.default.layout || MainLayout;
    return page.default;
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el);
  },
  progress: {
    color: '#4B5563',
  },
});
