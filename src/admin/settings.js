/**
 * The Settings screen. The block has its settings in the editor, so this holds
 * only the old widget's option.
 */

/**
 * WordPress dependencies
 */
import apiFetch from '@wordpress/api-fetch';
import { Notice, ToggleControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const data = window.doilAdmin;

function WidgetCard() {
	const [ isOn, setOn ] = useState( data.fontAwesome );
	const [ status, setStatus ] = useState( '' );

	const save = ( value ) => {
		// Kept for when the user comes back to this screen.
		const keep = ( isLoaded ) => {
			data.fontAwesome = isLoaded;
			setOn( isLoaded );
		};

		keep( value );
		setStatus( 'saving' );
		apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				kamn_iconlist_options: {
					kamn_iconlist_fontawesome_control: value ? 1 : 0,
				},
			},
		} ).then(
			() => setStatus( 'saved' ),
			() => {
				keep( ! value );
				setStatus( 'error' );
			}
		);
	};

	return (
		<section className="doil-card">
			<h2>{ __( 'Old Icon List widget', 'icon-list' ) }</h2>
			<p>
				{ __(
					'Only for Icon List widgets made before version 1.0.0. They keep working as they are. For new lists, use the Icon List block.',
					'icon-list'
				) }
			</p>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Load Font Awesome for the widget', 'icon-list' ) }
				help={ __(
					'Turn it off if your theme already loads Font Awesome 4.',
					'icon-list'
				) }
				checked={ isOn }
				disabled={ status === 'saving' }
				onChange={ save }
			/>
			<div role="status">
				{ status === 'saved' && __( 'Saved.', 'icon-list' ) }
			</div>
			{ status === 'error' && (
				<Notice status="error" isDismissible={ false }>
					{ __( 'Could not save. Please try again.', 'icon-list' ) }
				</Notice>
			) }
		</section>
	);
}

/**
 * The Settings screen.
 *
 * @return {Element} Screen.
 */
export default function Settings() {
	return (
		<>
			<header className="doil-app__header">
				<h1>{ __( 'Settings', 'icon-list' ) }</h1>
				<p>
					{ __(
						'Layout, icons and colors of a list are in the block editor, in the settings of each list.',
						'icon-list'
					) }
				</p>
			</header>
			<WidgetCard />
		</>
	);
}
