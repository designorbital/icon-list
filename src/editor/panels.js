/**
 * The settings of a list and of one item, in the block sidebar.
 */

/**
 * WordPress dependencies
 */
import {
	PanelColorSettings,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis -- no stable API for all color palettes.
	__experimentalUseMultipleOriginColorsAndGradients as useMultipleOriginColorsAndGradients,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	RangeControl,
	SelectControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import IconPicker, { IconImage } from './icon-picker';
import {
	clean,
	DEFAULTS,
	toPickerColor,
	toSavedColor,
	useIcons,
} from './settings';

function IconButton( { value, onChange } ) {
	const current = useIcons()?.find( ( { name } ) => name === value );

	return (
		<IconPicker
			value={ value }
			onChange={ onChange }
			placement="left-start"
			renderToggle={ ( { isOpen, onToggle } ) => (
				<Button
					__next40pxDefaultSize
					variant="secondary"
					aria-expanded={ isOpen }
					aria-label={
						current
							? sprintf(
									/* translators: %s: Icon name. */
									__( 'Change icon: %s', 'icon-list' ),
									current.label
								)
							: undefined
					}
					onClick={ onToggle }
				>
					{ current && <IconImage icon={ current } /> }
					{ current?.label ??
						value ??
						__( 'Choose icon', 'icon-list' ) }
				</Button>
			) }
		/>
	);
}

function Colors( { settings, update } ) {
	const { colors } = useMultipleOriginColorsAndGradients();
	const palette = colors.flatMap( ( origin ) => origin.colors );
	const row = ( key, label ) => ( {
		label,
		value: toPickerColor( settings[ key ], palette ),
		onChange: ( color ) =>
			update( { [ key ]: toSavedColor( color, palette ) } ),
	} );

	return (
		<PanelColorSettings
			className="doil-colors"
			title={ __( 'Icon colors', 'icon-list' ) }
			enableAlpha
			__experimentalIsRenderedInSidebar
			colorSettings={ [
				row( 'color', __( 'Icon', 'icon-list' ) ),
				...( settings.shape
					? [
							row(
								'background',
								__( 'Icon background', 'icon-list' )
							),
						]
					: [] ),
			] }
		/>
	);
}

/**
 * The list's panel.
 *
 * @param {Object}                      props          Props.
 * @param {Object|undefined}            props.settings List settings.
 * @param {(settings?: Object) => void} props.onChange Receives the new settings.
 * @return {Element} Panel.
 */
export function ListPanel( { settings, onChange } ) {
	const isOn = !! settings?.icon;
	const update = ( changes ) =>
		onChange( clean( { ...settings, ...changes } ) );
	const range = ( key, label, min, max, step, fallback ) => (
		<RangeControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			min={ min }
			max={ max }
			step={ step }
			allowReset
			resetFallbackValue={ fallback }
			value={ settings[ key ] ?? fallback }
			onChange={ ( value ) =>
				update( { [ key ]: value === fallback ? undefined : value } )
			}
		/>
	);
	const select = ( key, label, options, onSelect ) => (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ settings[ key ] ?? '' }
			options={ options.map( ( [ value, name ] ) => ( {
				value,
				label: name,
			} ) ) }
			onChange={
				onSelect ?? ( ( value ) => update( { [ key ]: value } ) )
			}
		/>
	);

	return (
		<PanelBody title={ __( 'Icon List (DesignOrbital)', 'icon-list' ) }>
			<div className="doil-controls">
				<div className="doil-choose">
					<IconButton
						value={ settings?.icon }
						onChange={ ( icon ) => update( { icon } ) }
					/>
					{ isOn && (
						<Button
							__next40pxDefaultSize
							variant="tertiary"
							isDestructive
							onClick={ () => onChange( undefined ) }
						>
							{ __( 'Remove icons', 'icon-list' ) }
						</Button>
					) }
				</div>
				{ isOn && (
					<>
						{ select(
							'layout',
							__( 'Layout', 'icon-list' ),
							[
								[ '', __( 'List', 'icon-list' ) ],
								[ 'row', __( 'In a row', 'icon-list' ) ],
								[ 'columns', __( 'Columns', 'icon-list' ) ],
							],
							( layout ) =>
								update( {
									layout,
									columns: undefined,
									// Lines only fit items below each other.
									items:
										layout && settings.items === 'lines'
											? undefined
											: settings.items,
								} )
						) }
						{ settings.layout === 'columns' &&
							range(
								'columns',
								__( 'Columns, at most', 'icon-list' ),
								2,
								4,
								1,
								DEFAULTS.columns
							) }
						{ select( 'items', __( 'Items', 'icon-list' ), [
							[ '', __( 'Plain', 'icon-list' ) ],
							...( settings.layout
								? []
								: [
										[
											'lines',
											__(
												'Lines between items',
												'icon-list'
											),
										],
									] ),
							[ 'cards', __( 'Cards', 'icon-list' ) ],
						] ) }
						{ select(
							'shape',
							__( 'Shape behind the icon', 'icon-list' ),
							[
								[ '', __( 'None', 'icon-list' ) ],
								[ 'circle', __( 'Circle', 'icon-list' ) ],
								[
									'rounded',
									__( 'Rounded square', 'icon-list' ),
								],
								[ 'square', __( 'Square', 'icon-list' ) ],
							],
							( shape ) =>
								update( {
									shape,
									background: shape
										? settings.background
										: undefined,
								} )
						) }
						<Colors settings={ settings } update={ update } />
						{ range(
							'size',
							__( 'Icon size (em)', 'icon-list' ),
							0.5,
							6,
							0.05,
							DEFAULTS.size
						) }
						{ range(
							'gap',
							__( 'Space after the icon (em)', 'icon-list' ),
							0,
							3,
							0.05,
							DEFAULTS.gap
						) }
						{ range(
							'space',
							__( 'Space between items (em)', 'icon-list' ),
							0,
							4,
							0.05,
							settings.items === 'lines' ? 0.75 : DEFAULTS.space
						) }
					</>
				) }
			</div>
		</PanelBody>
	);
}

/**
 * The item's panel.
 *
 * @param {Object}                  props          Props.
 * @param {string|undefined}        props.icon     The item's own icon.
 * @param {string}                  props.listIcon The list's icon.
 * @param {(icon?: string) => void} props.onChange Receives the new icon.
 * @return {Element} Panel.
 */
export function ItemPanel( { icon, listIcon, onChange } ) {
	return (
		<PanelBody title={ __( 'Icon (DesignOrbital)', 'icon-list' ) }>
			<div className="doil-choose">
				<IconButton value={ icon ?? listIcon } onChange={ onChange } />
				{ icon && (
					<Button
						__next40pxDefaultSize
						variant="tertiary"
						onClick={ () => onChange( undefined ) }
					>
						{ __( 'Use the list’s icon', 'icon-list' ) }
					</Button>
				) }
			</div>
		</PanelBody>
	);
}
