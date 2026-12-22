/**
 * The list's settings: what they are, and the class names and variables they
 * give the list. Must match doil_get_list_props() in includes/list.php.
 */

/**
 * WordPress dependencies
 */
import { store as blockEditorStore } from '@wordpress/block-editor';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';

export const LIST = 'core/list';
export const ITEM = 'core/list-item';
export const DEFAULT_ICON = 'core/check';

export const DEFAULTS = { size: 1.25, gap: 0.6, space: 0.5, columns: 2 };

const PRESET = /^var:preset\|color\|([a-z0-9-]+)$/;
const UNITS = { size: 'em', gap: 'em', space: 'em', columns: '' };

/**
 * Leaves out settings without a value: only what was changed is saved.
 *
 * @param {Object} settings Settings.
 * @return {Object} Settings with a value.
 */
export const clean = ( settings ) =>
	Object.fromEntries(
		Object.entries( settings ).filter(
			( [ , value ] ) => value !== undefined && value !== ''
		)
	);

/**
 * Returns the class names and variables of a list.
 *
 * @param {Object} settings List settings.
 * @return {{className: string, style: Object}} Class names and variables.
 */
export function getListProps( settings ) {
	const style = {};

	Object.entries( UNITS ).forEach( ( [ key, unit ] ) => {
		if ( settings[ key ] !== undefined ) {
			style[ `--doil-${ key }` ] = `${ settings[ key ] }${ unit }`;
		}
	} );
	[ 'color', 'background' ].forEach( ( key ) => {
		if ( settings[ key ] ) {
			style[ `--doil-${ key }` ] = settings[ key ].replace(
				PRESET,
				'var(--wp--preset--color--$1)'
			);
		}
	} );

	return {
		className: [ 'shape', 'layout', 'items' ]
			.filter( ( key ) => settings[ key ] )
			.map( ( key ) => `doil-${ settings[ key ] }` )
			.join( ' ' ),
		style,
	};
}

/**
 * Returns the settings a list or item follows: its own list's, or those of
 * the nearest list around it. Numbered lists keep their numbers.
 *
 * @param {string}  clientId Block client ID.
 * @param {boolean} isList   Whether the block is a list.
 * @return {?Object} Settings, or null when it is not an icon list.
 */
export function useListSettings( clientId, isList ) {
	return useSelect(
		( select ) => {
			const { getBlockAttributes, getBlockParentsByBlockName } =
				select( blockEditorStore );
			// Nearest first.
			const lists = getBlockParentsByBlockName( clientId, LIST, true );
			const chain = ( isList ? [ clientId, ...lists ] : lists ).map(
				( id ) => getBlockAttributes( id )
			);

			if ( ! chain[ 0 ] || chain[ 0 ].ordered ) {
				return null;
			}

			const settings = chain.find( ( list ) => list?.doilList )?.doilList;

			return settings?.icon ? settings : null;
		},
		[ clientId, isList ]
	);
}

/**
 * Returns WordPress's icon library: one request, shared by every list.
 *
 * @param {boolean} isNeeded Whether to load it.
 * @return {?Object[]} Icons, or null while they load.
 */
export const useIcons = ( isNeeded = true ) =>
	useSelect(
		( select ) =>
			isNeeded
				? select( coreStore ).getEntityRecords( 'root', 'icon' )
				: null,
		[ isNeeded ]
	);

/**
 * Returns a theme color as it is saved: by name, so it follows the theme.
 *
 * @param {string} color   Chosen color.
 * @param {Array}  palette Colors of the theme and the user.
 * @return {string} Saved color.
 */
export const toSavedColor = ( color, palette ) => {
	const preset = palette.find( ( item ) => item.color === color );

	return preset ? `var:preset|color|${ preset.slug }` : color;
};

/**
 * Returns a saved color for the color picker.
 *
 * @param {string} saved   Saved color.
 * @param {Array}  palette Colors of the theme and the user.
 * @return {string|undefined} Color.
 */
export const toPickerColor = ( saved, palette ) => {
	const slug = saved?.match( PRESET )?.[ 1 ];

	return slug ? palette.find( ( item ) => item.slug === slug )?.color : saved;
};
