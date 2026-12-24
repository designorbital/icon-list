/**
 * Icons for WordPress's List block: the "Icon List" entry in the inserter, the
 * settings and the preview in the editor. The icons on the site are added in
 * includes/list.php.
 */

/**
 * WordPress dependencies
 */
import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { isUnmodifiedBlock, registerBlockVariation } from '@wordpress/blocks';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';
import { formatListBullets } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import './category';
import { DesignModal, DesignPlaceholder } from './designs';
import IconPicker, { IconImage } from './icon-picker';
import { ItemPanel, ListPanel } from './panels';
import {
	clean,
	getListProps,
	ITEM,
	LIST,
	useIcons,
	useListSettings,
} from './settings';
import './editor.scss';
import './style.scss';

const ATTRIBUTES = { [ LIST ]: 'doilList', [ ITEM ]: 'doilItem' };

addFilter(
	'blocks.registerBlockType',
	'icon-list/attributes',
	( settings, name ) =>
		ATTRIBUTES[ name ]
			? {
					...settings,
					attributes: {
						...settings.attributes,
						[ ATTRIBUTES[ name ] ]: { type: 'object' },
					},
				}
			: settings
);

// An empty setting shows Choose and Start blank first.
registerBlockVariation( LIST, {
	name: 'icon-list',
	title: __( 'Icon List (DesignOrbital)', 'icon-list' ),
	description: __(
		'A list with icons: check lists, contact details, features and more.',
		'icon-list'
	),
	category: window.doilEditor?.category,
	icon: formatListBullets,
	keywords: [
		__( 'check list', 'icon-list' ),
		__( 'bullet', 'icon-list' ),
		__( 'contact', 'icon-list' ),
		__( 'features', 'icon-list' ),
	],
	attributes: { doilList: {} },
	scope: [ 'inserter' ],
	isActive: ( { doilList } ) => !! doilList,
	// The preview starts from the empty setting above, so the look comes from
	// the class names and each item's own icon.
	example: {
		viewportWidth: 400,
		attributes: { className: 'doil-list doil-circle' },
		innerBlocks: [
			[ __( 'Free delivery', 'icon-list' ), 'core/cart' ],
			[ __( 'Easy returns', 'icon-list' ), 'core/receipt' ],
			[ __( 'Friendly help', 'icon-list' ), 'core/comment' ],
		].map( ( [ content, icon ] ) => ( {
			name: ITEM,
			attributes: { content, doilItem: { icon } },
		} ) ),
	},
} );

function ListEdit( { BlockEdit, ...props } ) {
	const { attributes, clientId, isSelected, setAttributes } = props;
	const { doilList, ordered } = attributes;
	const [ isChoosing, setChoosing ] = useState( false );
	// WordPress adds a first, empty item to a new list.
	const isEmpty = useSelect(
		( select ) => {
			const items = select( blockEditorStore ).getBlocks( clientId );

			return (
				items.length === 0 ||
				( items.length === 1 &&
					isUnmodifiedBlock( items[ 0 ], 'content' ) &&
					! items[ 0 ].innerBlocks.length )
			);
		},
		[ clientId ]
	);

	if ( doilList && ! doilList.icon && isEmpty ) {
		return (
			<DesignPlaceholder
				clientId={ clientId }
				setAttributes={ setAttributes }
			/>
		);
	}

	return (
		<>
			<BlockEdit { ...props } />
			{ isSelected && ! ordered && (
				<InspectorControls>
					<ListPanel
						settings={ doilList }
						onChange={ ( value ) =>
							setAttributes( { doilList: value } )
						}
					/>
				</InspectorControls>
			) }
			{ isSelected && ! ordered && doilList?.icon && (
				<BlockControls group="other">
					<ToolbarButton onClick={ () => setChoosing( true ) }>
						{ __( 'Change design', 'icon-list' ) }
					</ToolbarButton>
				</BlockControls>
			) }
			{ isChoosing && (
				<DesignModal
					clientId={ clientId }
					onClose={ () => setChoosing( false ) }
					onChoose={ ( list ) =>
						// Only the look: texts, icons and colors stay.
						setAttributes( {
							doilList: clean( {
								...list.attributes.doilList,
								icon: doilList.icon,
								color: doilList.color,
								background: list.attributes.doilList.shape
									? doilList.background
									: undefined,
							} ),
						} )
					}
				/>
			) }
		</>
	);
}

function ItemControls( { clientId, attributes, setAttributes } ) {
	const list = useListSettings( clientId, false );
	const icons = useIcons( !! list );

	if ( ! list ) {
		return null;
	}

	const own = attributes.doilItem?.icon;
	const current = icons?.find(
		( { name } ) => name === ( own ?? list.icon )
	);
	const setIcon = ( icon ) =>
		setAttributes( { doilItem: icon ? { icon } : undefined } );

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<IconPicker
						value={ own ?? list.icon }
						onChange={ setIcon }
						placement="bottom-start"
						renderToggle={ ( { isOpen, onToggle } ) => (
							<ToolbarButton
								label={ __( 'Change icon', 'icon-list' ) }
								aria-expanded={ isOpen }
								onClick={ onToggle }
							>
								{ current ? (
									<IconImage icon={ current } />
								) : (
									__( 'Icon', 'icon-list' )
								) }
							</ToolbarButton>
						) }
					/>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<ItemPanel
					icon={ own }
					listIcon={ list.icon }
					onChange={ setIcon }
				/>
			</InspectorControls>
		</>
	);
}

addFilter(
	'editor.BlockEdit',
	'icon-list/controls',
	createHigherOrderComponent(
		( BlockEdit ) => ( props ) => {
			if ( props.name === LIST ) {
				return <ListEdit { ...props } BlockEdit={ BlockEdit } />;
			}

			return (
				<>
					<BlockEdit { ...props } />
					{ props.name === ITEM && props.isSelected && (
						<ItemControls { ...props } />
					) }
				</>
			);
		},
		'withIconListControls'
	)
);

const useIconVariable = ( name ) => {
	const icon = useIcons( !! name )?.find( ( item ) => item.name === name );

	return icon
		? {
				'--doil-icon': `url("data:image/svg+xml,${ encodeURIComponent(
					icon.content
				) }")`,
			}
		: undefined;
};

const addProps = ( props, className, style ) => ( {
	...props,
	className: [ props.className, className ].filter( Boolean ).join( ' ' ),
	wrapperProps: {
		...props.wrapperProps,
		style: { ...props.wrapperProps?.style, ...style },
	},
} );

// The canvas draws the icons with CSS, from classes and variables on the
// blocks' wrappers.
function ListPreview( { BlockListBlock, ...props } ) {
	const own = props.attributes.doilList;
	const settings = useListSettings( props.clientId, true );
	const icon = useIconVariable( settings?.icon );

	if ( ! settings ) {
		return <BlockListBlock { ...props } />;
	}

	// A list inside an item follows the outer one, but not its layout.
	const { className, style } = own
		? getListProps( own )
		: { className: '', style: {} };

	return (
		<BlockListBlock
			{ ...addProps( props, `doil-list ${ className }`, {
				...style,
				...icon,
			} ) }
		/>
	);
}

function ItemPreview( { BlockListBlock, ...props } ) {
	const icon = useIconVariable( props.attributes.doilItem?.icon );

	return (
		<BlockListBlock { ...( icon ? addProps( props, '', icon ) : props ) } />
	);
}

addFilter(
	'editor.BlockListBlock',
	'icon-list/preview',
	createHigherOrderComponent(
		( BlockListBlock ) => ( props ) => {
			if ( props.name === LIST ) {
				return (
					<ListPreview
						{ ...props }
						BlockListBlock={ BlockListBlock }
					/>
				);
			}
			if ( props.name === ITEM ) {
				return (
					<ItemPreview
						{ ...props }
						BlockListBlock={ BlockListBlock }
					/>
				);
			}

			return <BlockListBlock { ...props } />;
		},
		'withIconListPreview'
	)
);
