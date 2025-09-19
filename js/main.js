// 导入必要的模块
import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import router from './router';
import App from './App.vue';

// 创建 Vue 应用实例
const app = createApp(App);

// 使用插件
app.use(router);
app.use(ElementPlus);

// 挂载应用
app.mount('#app');
