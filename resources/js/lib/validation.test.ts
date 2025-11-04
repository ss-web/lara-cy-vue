import { describe, it, expect } from 'vitest';
import { validateTaskPayload } from './validation';

describe('validateTaskPayload', () => {
	it('flags required fields', () => {
		const issues = validateTaskPayload({
			title: '',
			description: '',
			start_date: '',
			end_date: '',
			assigned_user_id: '',
			status_id: ''
		});
		expect(issues.some((i) => i.field === 'title')).toBe(true);
		expect(issues.some((i) => i.field === 'start_date')).toBe(true);
		expect(issues.some((i) => i.field === 'end_date')).toBe(true);
		expect(issues.some((i) => i.field === 'assigned_user_id')).toBe(true);
		expect(issues.some((i) => i.field === 'status_id')).toBe(true);
	});

	it('flags wrong date order', () => {
		const issues = validateTaskPayload({
			title: 'A',
			description: '',
			start_date: '2025-01-10',
			end_date: '2025-01-01',
			assigned_user_id: 1,
			status_id: 1
		});
		expect(issues.some((i) => i.field === 'end_date')).toBe(true);
	});

	it('passes valid payload', () => {
		const issues = validateTaskPayload({
			title: 'A',
			description: '',
			start_date: '2025-01-01',
			end_date: '2025-01-10',
			assigned_user_id: 1,
			status_id: 1
		});
		expect(issues.length).toBe(0);
	});
});
