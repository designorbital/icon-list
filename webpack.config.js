/**
 * Webpack config: the `@wordpress/scripts` defaults with the plugin's two
 * scripts, the block editor and the admin page.
 */
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		'editor/index': path.resolve( __dirname, 'src/editor/index.js' ),
		'admin/index': path.resolve( __dirname, 'src/admin/index.js' ),
	},
};
