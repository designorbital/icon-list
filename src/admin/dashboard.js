/**
 * The Dashboard screen: the first step, what the plugin offers, and help.
 */

/**
 * WordPress dependencies
 */
import { Button, ExternalLink } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import {
	Icon,
	lifesaver,
	page,
	seen,
	starEmpty as star,
} from '@wordpress/icons';

/**
 * The help cards. A card without a link is left out.
 *
 * @return {Element} Cards.
 */
function HelpCards() {
	const { docs, preview, contact, review } = window.doilAdmin.links;
	const cards = [
		{
			href: docs,
			icon: page,
			title: __( 'Documentation', 'icon-list' ),
			text: __(
				'Step-by-step help with lists and designs.',
				'icon-list'
			),
			link: __( 'Read the docs', 'icon-list' ),
		},
		{
			href: preview,
			icon: seen,
			title: __( 'Live Preview', 'icon-list' ),
			text: __( 'See every design before you use it.', 'icon-list' ),
			link: __( 'View the designs', 'icon-list' ),
		},
		{
			href: contact,
			icon: lifesaver,
			title: __( 'Need help?', 'icon-list' ),
			text: __(
				'Questions, or something not working? Send us a message.',
				'icon-list'
			),
			link: __( 'Contact us', 'icon-list' ),
		},
		{
			href: review,
			icon: star,
			title: __( 'Enjoying the plugin?', 'icon-list' ),
			text: __(
				'An honest review helps other people find it and helps us improve it.',
				'icon-list'
			),
			link: __( 'Write a review', 'icon-list' ),
		},
	].filter( ( { href } ) => href );

	return (
		<div className="doil-help-cards">
			{ cards.map( ( { href, icon, title, text, link } ) => (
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
	);
}

/**
 * The Dashboard screen.
 *
 * @return {Element} Screen.
 */
export default function Dashboard() {
	const { version, links, hasStarterBlocks } = window.doilAdmin;

	return (
		<>
			<header className="doil-app__header">
				<h1>{ __( 'Dashboard', 'icon-list' ) }</h1>
			</header>
			<div className="doil-dashboard">
				<div className="doil-dashboard__main">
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
								href="#/get-started"
							>
								{ __( 'Get started', 'icon-list' ) }
							</Button>
							<span>
								{ sprintf(
									/* translators: %s: plugin version number. */
									__( 'Version %s', 'icon-list' ),
									version
								) }
							</span>
						</div>
					</section>
					{ ! hasStarterBlocks && links.starterBlocks && (
						<section className="doil-card">
							<h2>{ __( 'More free blocks', 'icon-list' ) }</h2>
							<p>
								{ __(
									'DesignOrbital Starter Blocks adds sliders, counters, a countdown and more.',
									'icon-list'
								) }
							</p>
							<ExternalLink href={ links.starterBlocks }>
								{ __( 'See Starter Blocks', 'icon-list' ) }
							</ExternalLink>
						</section>
					) }
				</div>
				<HelpCards />
			</div>
		</>
	);
}
