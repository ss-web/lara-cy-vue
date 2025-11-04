import { defineConfig } from 'cypress';

export default defineConfig({
	e2e: {
		baseUrl: 'http://127.0.0.1:8000',
		supportFile: false,
		specPattern: 'cypress/e2e/**/*.cy.ts'
	},

	component: {
		devServer: {
			framework: 'vue',
			bundler: 'vite'
		}
	}
});
