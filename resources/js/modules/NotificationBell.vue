<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

type Notification = {
	id: string;
	data: {
		task_id: number;
		task_title: string;
		action: string;
		message: string;
	};
	read_at: string | null;
	created_at: string;
};

const notifications = ref<Notification[]>([]);
const unreadCount = ref(0);
const showList = ref(false);
let pollInterval: ReturnType<typeof setInterval> | null = null;

function handleClickOutside(event: MouseEvent) {
	const target = event.target as HTMLElement;
	if (!target.closest('.notification-bell')) {
		showList.value = false;
	}
}

async function fetchNotifications() {
	try {
		const { data } = await axios.get('/api/notifications', { params: { per_page: 10 } });
		// Handle paginated or direct array response
		if (Array.isArray(data)) {
			notifications.value = data;
		} else if (data.data && Array.isArray(data.data)) {
			notifications.value = data.data;
		} else {
			notifications.value = [];
		}
	} catch (e) {
		console.error('Failed to fetch notifications', e);
		notifications.value = [];
	}
}

async function fetchUnreadCount() {
	try {
		const { data } = await axios.get('/api/notifications/unread');
		unreadCount.value = data.count || 0;
	} catch (e) {
		console.error('Failed to fetch unread count', e);
	}
}

async function markAsRead(id: string) {
	try {
		await axios.post(`/api/notifications/${id}/read`);
		await Promise.all([fetchNotifications(), fetchUnreadCount()]);
	} catch (e) {
		console.error('Failed to mark as read', e);
	}
}

async function markAllAsRead() {
	try {
		await axios.post('/api/notifications/read-all');
		await Promise.all([fetchNotifications(), fetchUnreadCount()]);
	} catch (e) {
		console.error('Failed to mark all as read', e);
	}
}

async function refresh() {
	await Promise.all([fetchNotifications(), fetchUnreadCount()]);
}

onMounted(async () => {
	await refresh();
	pollInterval = setInterval(async () => {
		await fetchUnreadCount();
	}, 30000); // poll every 30s
	document.addEventListener('click', handleClickOutside);

	// Listen for task creation/update events
	if (typeof window !== 'undefined') {
		window.addEventListener('task:created', refresh);
		window.addEventListener('task:reassigned', refresh);
		window.addEventListener('task:deleted', refresh);
	}
});

onUnmounted(() => {
	if (pollInterval) clearInterval(pollInterval);
	document.removeEventListener('click', handleClickOutside);
	if (typeof window !== 'undefined') {
		window.removeEventListener('task:created', refresh);
		window.removeEventListener('task:reassigned', refresh);
		window.removeEventListener('task:deleted', refresh);
	}
});
</script>

<template>
	<div class="notification-bell">
		<button class="btn btn--ghost notification-bell__trigger" @click="showList = !showList">
			<span v-if="unreadCount > 0" class="notification-bell__badge">{{ unreadCount }}</span>
			🔔
		</button>

		<div v-if="showList" class="notification-bell__list panel">
			<div class="notification-bell__header">
				<h3 class="notification-bell__header-title">Notifications</h3>
				<button v-if="unreadCount > 0" class="btn btn--ghost" @click="markAllAsRead">
					Mark all read
				</button>
			</div>
			<div class="notification-bell__items">
				<div v-if="notifications.length === 0" class="notification-bell__empty">
					No notifications
				</div>
				<div
					v-for="n in notifications"
					:key="n.id"
					:class="['notification-bell__item', { 'notification-bell__item--unread': !n.read_at }]"
					@click="markAsRead(n.id)"
				>
					<div class="notification-bell__item-title">{{ n.data.message }}</div>
					<div class="notification-bell__item-time">
						{{ new Date(n.created_at).toLocaleString() }}
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<style scoped>
.notification-bell {
	position: relative;
}

.notification-bell__trigger {
	position: relative;
}

.notification-bell__badge {
	position: absolute;
	top: -4px;
	right: -4px;
	background: var(--danger);
	color: white;
	border-radius: 50%;
	width: 18px;
	height: 18px;
	font-size: 11px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: 700;
}

.notification-bell__list {
	position: absolute;
	top: 100%;
	right: 0;
	margin-top: 8px;
	width: 320px;
	max-height: 400px;
	overflow-y: auto;
	z-index: 100;
}

.notification-bell__header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 12px;
	border-bottom: 1px solid var(--border);
}

.notification-bell__header-title {
	margin: 0;
	font-size: 14px;
	font-weight: 700;
}

.notification-bell__items {
	max-height: 320px;
	overflow-y: auto;
}

.notification-bell__item {
	padding: 12px;
	border-bottom: 1px solid var(--border);
	cursor: pointer;
	transition: background 0.15s;
}

.notification-bell__item:hover {
	background: rgba(59, 130, 246, 0.1);
}

.notification-bell__item--unread {
	background: rgba(59, 130, 246, 0.15);
}

.notification-bell__item-title {
	font-weight: 500;
	margin-bottom: 4px;
}

.notification-bell__item-time {
	font-size: 12px;
	color: var(--muted);
}

.notification-bell__empty {
	padding: 24px;
	text-align: center;
	color: var(--muted);
}
</style>
