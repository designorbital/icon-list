/**
 * Gives the "DesignOrbital Blocks" inserter category its small logo. PHP can
 * only name a Dashicon, so the image is set here.
 */

/**
 * WordPress dependencies
 */
import { updateCategory } from '@wordpress/blocks';

/**
 * Internal dependencies
 */
import logo from './logo.webp';

// A component, not an element: core's Icon would force an element to 24px.
const CategoryLogo = () => <img src={ logo } alt="" width="18" height="18" />;

if ( window.doilEditor?.category ) {
	updateCategory( window.doilEditor.category, { icon: CategoryLogo } );
}
