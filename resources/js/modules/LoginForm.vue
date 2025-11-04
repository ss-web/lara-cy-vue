<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';

const email = ref('admin@example.com');
const password = ref('password');
const error = ref<string | null>(null);
const loading = ref(false);

const emit = defineEmits<{ (e: 'authed', token: string): void }>();

async function login() {
	error.value = null;
	loading.value = true;
	try {
		const { data } = await axios.post('/api/login', {
			email: email.value,
			password: password.value
		});
		emit('authed', data.token);
	} catch (e: any) {
		error.value = e?.response?.data?.message || 'Login failed';
	} finally {
		loading.value = false;
	}
}
</script>

<template>
	<div class="login panel">
		<div class="field">
			<label class="field__label">Email</label>
			<input class="input" v-model="email" type="email" />
		</div>
		<div class="field field--spaced">
			<label class="field__label">Password</label>
			<input class="input" v-model="password" type="password" />
		</div>
		<div class="login__actions">
			<button class="btn btn--primary" :disabled="loading" @click="login">
				<span v-if="loading" class="btn__spinner"></span>
				<span v-else>Login</span>
			</button>
		</div>
		<p v-if="error" class="login__error">{{ error }}</p>
	</div>
</template>
