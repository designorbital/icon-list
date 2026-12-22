/**
 * Choosing an icon from WordPress's icon library.
 */

/**
 * WordPress dependencies
 */
import {
	Button,
	Dropdown,
	SearchControl,
	Spinner,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import { useIcons } from './settings';

// "Móvil" is found by "movil".
const normalize = ( text ) =>
	text
		.normalize( 'NFD' )
		.replace( /[\u0300-\u036f]/g, '' )
		.toLowerCase()
		.trim();

const matches = ( icon, search ) =>
	[ icon.name, icon.label, ...( icon.keywords ?? [] ) ].some( ( text ) =>
		normalize( text ).includes( search )
	);

/**
 * The drawing of one icon. WordPress cleans the SVG of every icon it registers.
 *
 * @param {Object} props      Props.
 * @param {Object} props.icon Icon from the library.
 * @return {Element} Icon.
 */
export function IconImage( { icon } ) {
	return (
		<span
			aria-hidden="true"
			className="doil-icon-image"
			dangerouslySetInnerHTML={ { __html: icon.content } }
		/>
	);
}

function IconGrid( { value, onChange } ) {
	const icons = useIcons();
	const [ search, setSearch ] = useState( '' );
	const term = normalize( search );
	const found = icons?.filter( ( icon ) => matches( icon, term ) );

	return (
		<div className="doil-picker">
			<SearchControl
				__nextHasNoMarginBottom
				label={ __( 'Search icons', 'icon-list' ) }
				placeholder={ __( 'Search icons', 'icon-list' ) }
				value={ search }
				onChange={ setSearch }
			/>
			{ ! found && <Spinner /> }
			{ found?.length === 0 && (
				<p className="doil-picker__message" role="status">
					{ __( 'No icons found.', 'icon-list' ) }
				</p>
			) }
			{ found?.length > 0 && (
				<div className="doil-picker__grid">
					{ found.map( ( icon ) => (
						<Button
							key={ icon.name }
							__next40pxDefaultSize
							label={ icon.label }
							showTooltip
							isPressed={ icon.name === value }
							onClick={ () => onChange( icon.name ) }
						>
							<IconImage icon={ icon } />
						</Button>
					) ) }
				</div>
			) }
		</div>
	);
}

/**
 * A button that opens the icons.
 *
 * @param {Object}                     props              Props.
 * @param {string|undefined}           props.value        Name of the chosen icon.
 * @param {(name: string) => void}     props.onChange     Receives the new icon's name.
 * @param {(state: Object) => Element} props.renderToggle Draws the button.
 * @param {string}                     props.placement    Where the icons open.
 * @return {Element} Dropdown.
 */
export default function IconPicker( {
	value,
	onChange,
	renderToggle,
	placement,
} ) {
	return (
		<Dropdown
			popoverProps={ { placement } }
			renderToggle={ renderToggle }
			renderContent={ ( { onClose } ) => (
				<IconGrid
					value={ value }
					onChange={ ( name ) => {
						onChange( name );
						onClose();
					} }
				/>
			) }
		/>
	);
}
