export type ValidationIssue = { field?: string; message: string };

export function isNonEmpty(value: unknown): boolean {
	return typeof value === 'string' ? value.trim().length > 0 : value !== '' && value != null;
}

export function isValidDate(value: unknown): boolean {
	if (typeof value !== 'string' || !value) return false;
	const d = new Date(value);
	return !Number.isNaN(d.getTime());
}

export function isDateOrderValid(start: string, end: string): boolean {
	if (!isValidDate(start) || !isValidDate(end)) return false;
	return new Date(start).getTime() <= new Date(end).getTime();
}

export type TaskPayload = {
	title: string;
	description?: string;
	start_date: string;
	end_date: string;
	assigned_user_id: number | '';
	status_id: number | '';
};

export function validateTaskPayload(payload: TaskPayload): ValidationIssue[] {
	const issues: ValidationIssue[] = [];

	if (!isNonEmpty(payload.title)) {
		issues.push({ field: 'title', message: 'Title is required' });
	}

	if (!isValidDate(payload.start_date)) {
		issues.push({ field: 'start_date', message: 'Start date is required' });
	}
	if (!isValidDate(payload.end_date)) {
		issues.push({ field: 'end_date', message: 'End date is required' });
	}
	if (isValidDate(payload.start_date) && isValidDate(payload.end_date)) {
		if (!isDateOrderValid(payload.start_date, payload.end_date)) {
			issues.push({ field: 'end_date', message: 'End date must be after or equal to start date' });
		}
	}

	if (payload.assigned_user_id === '' || Number.isNaN(Number(payload.assigned_user_id))) {
		issues.push({ field: 'assigned_user_id', message: 'Assignee is required' });
	}
	if (payload.status_id === '' || Number.isNaN(Number(payload.status_id))) {
		issues.push({ field: 'status_id', message: 'Status is required' });
	}

	return issues;
}
