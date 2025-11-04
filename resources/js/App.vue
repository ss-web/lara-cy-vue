<script setup lang="ts">
import { computed, ref } from 'vue';
import axios from 'axios';
import LoginForm from './modules/LoginForm.vue';
import NotificationBell from './modules/NotificationBell.vue';

const token = ref<string | null>(localStorage.getItem('token'));
const isAuthed = computed(() => !!token.value);
const networkMessage = ref<string | null>(null);

function setToken(t: string) {
	token.value = t;
	localStorage.setItem('token', t);
	axios.defaults.headers.common['Authorization'] = `Bearer ${t}`;
}

function logout() {
	token.value = null;
	localStorage.removeItem('token');
	delete axios.defaults.headers.common['Authorization'];
}

const saved = localStorage.getItem('token');
if (saved) {
	axios.defaults.headers.common['Authorization'] = `Bearer ${saved}`;
}

// listen to global network errors
if (typeof window !== 'undefined') {
	window.addEventListener('network:error', (e: Event) => {
		const ce = e as CustomEvent;
		networkMessage.value = ce.detail?.message || 'Network error';
		setTimeout(() => {
			networkMessage.value = null;
		}, 4000);
	});
}
</script>

<template>
	<div class="app">
		<div v-if="networkMessage" class="panel app__banner">
			{{ networkMessage }}
		</div>
		<div class="app__header">
			<h1 v-if="isAuthed" class="app__title app__header-title">Task Admin</h1>
			<div class="app__header-actions">
				<NotificationBell v-if="isAuthed" />
				<button v-if="isAuthed" class="btn btn--ghost" @click="logout">Logout</button>
			</div>
		</div>
		<LoginForm v-if="!isAuthed" @authed="setToken" />
		<router-view v-else />
	</div>
</template>

<style scoped></style>
