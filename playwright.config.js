// Configuration des tests automatiques du socle.
// Adresse du site testé : variable SOCLE_URL, sinon le site Studio par défaut.
// Le plus simple : .\scripts\tester-demo.ps1 -Demo feuillance (trouve l'adresse du site tout seul).
const { defineConfig, devices } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: './tests/e2e',
	// Vérifie une fois que le site répond et repère la démo (Cuivrance ou Feuillance).
	globalSetup: require.resolve( './tests/verifier-site.js' ),
	timeout: 30000,
	// Garde-fou : la série complète s'arrête au bout de 20 minutes au lieu de rester bloquée.
	globalTimeout: 20 * 60 * 1000,
	retries: 0,
	reporter: [ [ 'list' ], [ 'html', { open: 'never' } ] ],
	use: {
		baseURL: process.env.SOCLE_URL || 'http://localhost:8881',
		trace: 'retain-on-failure',
		// Une page ou un clic qui ne répond pas fait échouer le test au lieu de le bloquer.
		navigationTimeout: 20000,
		actionTimeout: 10000,
	},
	projects: [
		{ name: 'mobile', use: { ...devices[ 'Pixel 7' ] } },
		{ name: 'ordinateur', use: { ...devices[ 'Desktop Chrome' ] } },
	],
} );
