import { createRouter, createWebHistory } from 'vue-router';
import TaskBoard from './modules/TaskBoard.vue';

const routes = [{ path: '/', name: 'tasks', component: TaskBoard }];

export const router = createRouter({
	history: createWebHistory(),
	routes
});
