describe('Task CRUD', () => {
	function login() {
		cy.visit('/');
		cy.get('input[type="email"]').clear().type('admin@example.com');
		cy.get('input[type="password"]').clear().type('password');
		cy.contains('button', 'Login').click();
		cy.contains('button', 'New Task', { timeout: 10000 }).should('be.visible');
	}

	it('creates and deletes a task', () => {
		login();

		const title = `E2E Task ${Date.now()}`;

		// open create modal
		cy.contains('button', 'New Task').click();

		// fill form
		cy.get('.modal').within(() => {
			cy.get('input.input').first().clear().type(title);
			cy.get('textarea.textarea').clear().type('Created by Cypress');
			cy.get('input[type="date"]').first().type('2025-01-01');
			cy.get('input[type="date"]').eq(1).type('2025-01-05');
			// pick first user
			cy.get('select.select').first().select('1');
			// pick first status
			cy.get('select.select').eq(1).select('1');
			cy.contains('button', 'Save').click();
		});

		// verify task appears
		cy.contains('.task-card__title', title, { timeout: 10000 }).should('be.visible');

		// delete it
		cy.contains('.task-card', title).within(() => {
			cy.contains('button', 'Delete').click();
		});

		// verify removal
		cy.contains('.task-card__title', title).should('not.exist');
	});
});
