import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('./views/Home.vue')
  },
  {
    path: '/article/:id',
    name: 'Article',
    component: () => import('./views/Article.vue')
  },
  {
    path: '/articles',
    name: 'Articles',
    component: () => import('./views/Articles.vue')
  },
  {
    path: '/article/create',
    name: 'CreateArticle',
    component: () => import('./views/Articleedit.vue')
  },
  {
    path: '/article/edit/:id',
    name: 'EditArticle',
    component: () => import('./views/Articleedit.vue')
  },
  {
    path: '/about',
    name: 'About',
    component: () => import('./views/About.vue')
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('./views/NotFound.vue')
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
