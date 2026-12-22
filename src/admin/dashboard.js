/**
 * The Dashboard screen: the first steps and help.
 */

/**
 * WordPress dependencies
 */
import { Button, ExternalLink } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { blockDefault, Icon, lifesaver, page, seen } from '@wordpress/icons';

const data = window.doilAdmin;

// A card without a link is left out.
const HELP = [
	{
		href: data.links.docs,
		icon: page,
		title: __( 'Documentation', 'icon-list' ),
		text: __( 'Step-by-step help with lists and designs.', 'icon-list' ),
		link: __( 'Read the docs', 'icon-list' ),
	},
	{
		href: data.links.preview,
		icon: seen,
		title: __( 'Live Preview', 'icon-list' ),
		text: __( 'See every design before you use it.', 'icon-list' ),
		link: __( 'View the designs', 'icon-list' ),
	},
	{
		href: data.links.contact,
		icon: lifesaver,
		title: __( 'Need help?', 'icon-list' ),
		text: __(
			'Questions, or something not working? Send us a message.',
			'icon-list'
		),
		link: __( 'Contact us', 'icon-list' ),
	},
	{
		href: data.hasStarterBlocks ? '' : data.links.starterBlocks,
		icon: blockDefault,
		title: __( 'More free blocks', 'icon-list' ),
		text: __(
			'DesignOrbital Starter Blocks adds sliders, counters, a countdown and more.',
			'icon-list'
		),
		link: __( 'See Starter Blocks', 'icon-list' ),
	},
].filter( ( { href } ) => href );

/**
 * The Dashboard screen.
 *
 * @return {Element} Screen.
 */
export default function Dashboard() {
	return (
		<>
			<header className="doil-app__header">
				<h1>{ __( 'Dashboard', 'icon-list' ) }</h1>
			</header>
			<section className="doil-card doil-welcome">
				<h2>{ __( 'Welcome to Icon List', 'icon-list' ) }</h2>
				<p>
					{ __(
						'Make check lists, contact details and feature lists with the WordPress List block. Pick a ready-made design, then type your text right on the page.',
						'icon-list'
					) }
				</p>
				<div className="doil-welcome__actions">
					<Button
						__next40pxDefaultSize
						variant="primary"
						href={ data.newPageUrl }
					>
						{ __( 'Try it on a new page', 'icon-list' ) }
					</Button>
					<span>
						{ sprintf(
							/* translators: %s: plugin version number. */
							__( 'Version %s', 'icon-list' ),
							data.version
						) }
					</span>
				</div>
			</section>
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
			<div className="doil-help-cards">
				{ HELP.map( ( { href, icon, title, text, link } ) => (
					<section key={ title } className="doil-card">
						<h2>
							<Icon icon={ icon } size={ 24 } />
							{ title }
						</h2>
						<p>{ text }</p>
						<ExternalLink href={ href }>{ link }</ExternalLink>
					</section>
				) ) }
			</div>
		</>
	);
}
