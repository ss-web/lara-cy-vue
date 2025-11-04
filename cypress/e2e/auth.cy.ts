describe('Authentication flow', () => {
	it('logs in with demo credentials and shows board', () => {
		cy.visit('/');
		cy.get('#app', { timeout: 10000 }).should('exist');
		// login form should be visible initially
		cy.get('input[type="email"]', { timeout: 10000 }).should('be.visible');
		cy.get('input[type="password"]').should('be.visible');
		cy.get('input[type="email"]').clear().type('admin@example.com');
		cy.get('input[type="password"]').clear().type('password');
		cy.contains('button', 'Login').click();

		// after login, board should appear (filters/buttons visible)
		cy.contains('button', 'New Task', { timeout: 10000 }).should('be.visible');
		cy.contains('button', 'Logout').should('be.visible');
	});
});
