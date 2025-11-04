<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
import { validateTaskPayload } from '../lib/validation';

type User = { id: number; name: string };
type Status = { id: number; name: string };
type TaskPayload = {
	title: string;
	description?: string;
	start_date: string;
	end_date: string;
	assigned_user_id: number | '';
	status_id: number | '';
};

const props = defineProps<{
	modelValue: boolean;
	users: User[];
	statuses: Status[];
	taskId?: number | null;
	initial?: Partial<TaskPayload>;
}>();
const emit = defineEmits<{
	(e: 'update:modelValue', v: boolean): void;
	(e: 'saved'): void;
}>();

const form = ref<TaskPayload>({
	title: '',
	description: '',
	start_date: '',
	end_date: '',
	assigned_user_id: '',
	status_id: ''
});
const error = ref<string | null>(null);
const saving = ref(false);

watch(
	() => props.initial,
	(v) => {
		form.value = { ...form.value, ...(v as any) };
	},
	{ immediate: true }
);

async function submit() {
	error.value = null;
	saving.value = true;
	try {
		const issues = validateTaskPayload(form.value);
		if (issues.length) {
			error.value = issues[0].message;
			return;
		}
		const wasReassign =
			props.taskId && form.value.assigned_user_id !== props.initial?.assigned_user_id;
		if (props.taskId) {
			await axios.put(`/api/tasks/${props.taskId}`, form.value);
			if (wasReassign) {
				window.dispatchEvent(new CustomEvent('task:reassigned'));
			}
		} else {
			await axios.post('/api/tasks', form.value);
			window.dispatchEvent(new CustomEvent('task:created'));
		}
		emit('saved');
		emit('update:modelValue', false);
	} catch (e: any) {
		error.value = e?.response?.data?.message || 'Save failed';
	} finally {
		saving.value = false;
	}
}
</script>

<template>
	<div v-if="modelValue" class="modal">
		<div class="modal__panel panel">
			<h3 class="modal__title">{{ taskId ? 'Edit Task' : 'Create Task' }}</h3>

			<div class="modal__grid">
				<input class="input" v-model="form.title" placeholder="Title" />
				<textarea class="textarea" v-model="form.description" placeholder="Description"></textarea>
				<div class="row row--gap">
					<input class="input row__item--grow" v-model="form.start_date" type="date" />
					<input class="input row__item--grow" v-model="form.end_date" type="date" />
				</div>
				<select class="select" v-model.number="form.assigned_user_id">
					<option :value="''" disabled>Assign to...</option>
					<option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
				</select>
				<select class="select" v-model.number="form.status_id">
					<option :value="''" disabled>Status...</option>
					<option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.name }}</option>
				</select>
				<p v-if="error" class="muted text--danger">{{ error }}</p>
			</div>

			<div class="modal__actions">
				<button class="btn btn--ghost" @click="$emit('update:modelValue', false)">Cancel</button>
				<button class="btn btn--primary" :disabled="saving" @click="submit">Save</button>
			</div>
		</div>
	</div>
</template>

<style scoped></style>
