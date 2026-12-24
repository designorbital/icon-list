/**
 * Choosing a ready design: the empty Icon List with Choose and Start blank,
 * and the window with every design.
 */

/**
 * WordPress dependencies
 */
import {
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis -- core's Query Loop uses the same pattern list; there is no stable one.
	__experimentalBlockPatternsList as BlockPatternsList,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import { cloneBlock, createBlock } from '@wordpress/blocks';
import { Button, Modal, Placeholder } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { formatListBullets } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import { DEFAULT_ICON, ITEM, LIST } from './settings';

/**
 * The design window.
 *
 * @param {Object}                 props          Props.
 * @param {string}                 props.clientId Block client ID.
 * @param {(list: Object) => void} props.onChoose Receives the design's List block.
 * @param {() => void}             props.onClose  Closes the window.
 * @return {Element} Modal.
 */
export function DesignModal( { clientId, onChoose, onClose } ) {
	const patterns = useSelect(
		( select ) => {
			const { getBlockRootClientId, getPatternsByBlockTypes } =
				select( blockEditorStore );

			// The theme can have list patterns too: only the plugin's own.
			return getPatternsByBlockTypes(
				LIST,
				getBlockRootClientId( clientId )
			).filter( ( { name } ) => name.startsWith( 'icon-list/' ) );
		},
		[ clientId ]
	);

	return (
		<Modal
			title={ __( 'Choose a design', 'icon-list' ) }
			onRequestClose={ onClose }
			isFullScreen
		>
			<div className="doil-designs">
				<BlockPatternsList
					blockPatterns={ patterns }
					onClickPattern={ ( pattern, blocks ) => {
						onChoose( blocks[ 0 ] );
						onClose();
					} }
				/>
			</div>
		</Modal>
	);
}

/**
 * The Icon List before its first item.
 *
 * @param {Object}                       props               Props.
 * @param {string}                       props.clientId      Block client ID.
 * @param {(attributes: Object) => void} props.setAttributes Changes the block.
 * @return {Element} Placeholder.
 */
export function DesignPlaceholder( { clientId, setAttributes } ) {
	const [ isChoosing, setChoosing ] = useState( false );
	const { replaceInnerBlocks, selectBlock } = useDispatch( blockEditorStore );
	const isItemSelected = useSelect(
		( select ) =>
			select( blockEditorStore ).hasSelectedInnerBlock( clientId ),
		[ clientId ]
	);

	// The first item is selected but not shown yet: select the list instead.
	useEffect( () => {
		if ( isItemSelected ) {
			selectBlock( clientId );
		}
	}, [ clientId, isItemSelected, selectBlock ] );

	const start = ( doilList, items ) => {
		setAttributes( { doilList } );
		replaceInnerBlocks( clientId, items, true );
	};

	return (
		<div { ...useBlockProps() }>
			<Placeholder
				icon={ formatListBullets }
				label={ __( 'Icon List (DesignOrbital)', 'icon-list' ) }
				instructions={ __(
					'Choose a ready-made design or start blank.',
					'icon-list'
				) }
			>
				<Button
					__next40pxDefaultSize
					variant="primary"
					onClick={ () => setChoosing( true ) }
				>
					{ __( 'Choose', 'icon-list' ) }
				</Button>
				<Button
					__next40pxDefaultSize
					variant="secondary"
					onClick={ () =>
						start( { icon: DEFAULT_ICON }, [ createBlock( ITEM ) ] )
					}
				>
					{ __( 'Start blank', 'icon-list' ) }
				</Button>
			</Placeholder>
			{ isChoosing && (
				<DesignModal
					clientId={ clientId }
					onClose={ () => setChoosing( false ) }
					onChoose={ ( list ) =>
						start(
							list.attributes.doilList,
							list.innerBlocks.map( ( item ) =>
								cloneBlock( item )
							)
						)
					}
				/>
			) }
		</div>
	);
}
