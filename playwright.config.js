// Configuration des tests automatiques du socle.
// Adresse du site testé : variable SOCLE_URL, sinon le site Studio par défaut.
const { defineConfig, devices } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: './tests/e2e',
	timeout: 30000,
	retries: 0,
	reporter: [ [ 'list' ], [ 'html', { open: 'never' } ] ],
	use: {
		baseURL: process.env.SOCLE_URL || 'http://localhost:8881',
		trace: 'retain-on-failure',
	},
	projects: [
		{ name: 'mobile', use: { ...devices[ 'Pixel 7' ] } },
		{ name: 'ordinateur', use: { ...devices[ 'Desktop Chrome' ] } },
	],
} );
