/**
 * The Get started screen: a new list, or icons for a list the user has.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * The Get started screen.
 *
 * @return {Element} Screen.
 */
export default function GetStarted() {
	return (
		<>
			<header className="doil-app__header">
				<h1>{ __( 'Get started', 'icon-list' ) }</h1>
				<p>
					{ __(
						'Make a new list with icons, or add icons to a list you already have.',
						'icon-list'
					) }
				</p>
			</header>
			<div className="doil-columns">
				<section className="doil-card">
					<h2>{ __( 'Make a new list', 'icon-list' ) }</h2>
					<ol>
						<li>
							{ __(
								'Add the Icon List block to a page.',
								'icon-list'
							) }
						</li>
						<li>
							{ __(
								'Choose a design, or start blank.',
								'icon-list'
							) }
						</li>
						<li>
							{ __(
								'Type your text. Enter adds the next item.',
								'icon-list'
							) }
						</li>
						<li>
							{ __(
								'Change an item’s icon in its toolbar.',
								'icon-list'
							) }
						</li>
					</ol>
					<Button
						__next40pxDefaultSize
						variant="secondary"
						href={ window.doilAdmin.newPageUrl }
					>
						{ __( 'Add a new page', 'icon-list' ) }
					</Button>
				</section>
				<section className="doil-card">
					<h2>
						{ __( 'Add icons to a list you have', 'icon-list' ) }
					</h2>
					<ol>
						<li>
							{ __(
								'Select the whole List block, not one item.',
								'icon-list'
							) }
						</li>
						<li>
							{ __(
								'Open “Icon List (DesignOrbital)” in the block settings.',
								'icon-list'
							) }
						</li>
						<li>{ __( 'Choose an icon.', 'icon-list' ) }</li>
					</ol>
				</section>
			</div>
		</>
	);
}
