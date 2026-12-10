/**
 * Build config: extends the default @wordpress/scripts config.
 *
 * - build/admin:    admin panel (classic script, React).
 * - build/frontend: listing filter (ES module for the Interactivity API).
 */
const path = require( 'path' );

process.env.WP_EXPERIMENTAL_MODULES = true;

const [
	scriptConfig,
	moduleConfig,
] = require( '@wordpress/scripts/config/webpack.config' );

module.exports = [
	{
		...scriptConfig,
		entry: { index: './src/admin/index.js' },
		output: {
			...scriptConfig.output,
			path: path.resolve( __dirname, 'build/admin' ),
		},
	},
	{
		...moduleConfig,
		entry: { view: './src/frontend/view.js' },
		output: {
			...moduleConfig.output,
			path: path.resolve( __dirname, 'build/frontend' ),
		},
	},
];
