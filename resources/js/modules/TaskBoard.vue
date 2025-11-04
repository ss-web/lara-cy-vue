<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import TaskModal from './TaskModal.vue';

type User = { id: number; name: string };
type Status = { id: number; name: string };
type Task = {
	id: number;
	title: string;
	description?: string;
	start_date: string;
	end_date: string;
	status_id: number;
	assigned_user_id: number;
};

const users = ref<User[]>([]);
const statuses = ref<Status[]>([]);
const tasks = ref<Task[]>([]);
const loadingTasks = ref<boolean>(false);
const q = ref('');
const statusId = ref<number | ''>('' as any);
const assigneeId = ref<number | ''>('' as any);

async function fetchUsers() {
	const { data } = await axios.get('/api/users');
	users.value = data;
}

async function fetchStatuses() {
	const { data } = await axios.get('/api/statuses');
	statuses.value = data;
}

async function fetchTasks() {
	loadingTasks.value = true;
	const params: any = {};
	if (q.value) params.q = q.value;
	if (statusId.value) params.status_id = statusId.value;
	if (assigneeId.value) params.assigned_user_id = assigneeId.value;
	try {
		const { data } = await axios.get('/api/tasks', { params });
		tasks.value = data.data || data; // pagination aware
	} finally {
		loadingTasks.value = false;
	}
}

onMounted(async () => {
	await Promise.all([fetchUsers(), fetchStatuses(), fetchTasks()]);
});

const grouped = computed(() => {
	const byStatus: Record<number, Task[]> = {};
	for (const t of tasks.value) {
		if (!byStatus[t.status_id]) byStatus[t.status_id] = [];
		byStatus[t.status_id].push(t);
	}
	return byStatus;
});

function getStatusName(id: number): string {
	return statuses.value.find((s) => s.id === id)?.name || `Status #${id}`;
}

const showModal = ref(false);
const editTaskId = ref<number | null>(null);
const editInitial = ref<any>({});

function openCreate() {
	editTaskId.value = null;
	editInitial.value = {};
	showModal.value = true;
}

function openEdit(t: Task) {
	editTaskId.value = t.id;
	editInitial.value = {
		title: t.title,
		description: t.description,
		start_date: t.start_date,
		end_date: t.end_date,
		assigned_user_id: t.assigned_user_id,
		status_id: t.status_id
	};
	showModal.value = true;
}

async function removeTask(id: number) {
	await axios.delete(`/api/tasks/${id}`);
	await fetchTasks();
	// Refresh notifications after task deletion
	window.dispatchEvent(new CustomEvent('task:deleted'));
}
</script>

<template>
	<div>
		<div class="filters">
			<input
				class="input input--grow"
				v-model="q"
				placeholder="Search title/description"
				@keyup.enter="fetchTasks"
			/>
			<select class="select" v-model.number="statusId" @change="fetchTasks">
				<option :value="''">All statuses</option>
				<option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.name }}</option>
			</select>
			<select class="select" v-model.number="assigneeId" @change="fetchTasks">
				<option :value="''">All users</option>
				<option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
			</select>
			<button class="btn btn--success" @click="openCreate">New Task</button>
		</div>

		<div class="board">
			<div v-if="loadingTasks" class="board__state">
				<span class="spinner"></span>
				<span class="board__state-text">Loading tasks…</span>
			</div>
			<div v-for="(list, status) in grouped" :key="status" class="board__column panel">
				<h3 class="board__column-title">{{ getStatusName(status) }}</h3>
				<div v-for="t in list" :key="t.id" class="task-card">
					<div class="task-card__title">{{ t.title }}</div>
					<div class="task-card__meta">{{ t.start_date }} → {{ t.end_date }}</div>
					<div class="task-card__actions">
						<button class="btn btn--ghost" @click="openEdit(t)">Edit</button>
						<button class="btn btn--danger" @click="removeTask(t.id)">Delete</button>
					</div>
				</div>
			</div>
		</div>

		<TaskModal
			v-model="showModal"
			:users="users"
			:statuses="statuses"
			:task-id="editTaskId"
			:initial="editInitial"
			@saved="
				() => {
					fetchTasks();
				}
			"
		/>
	</div>
</template>

<style scoped>
.select {
	width: auto;
}
</style>
