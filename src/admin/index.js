/**
 * Settings → Icon List: a sidebar with the plugin's screens. A new feature
 * gets its own entry in NAV, once it works.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { createRoot, useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import {
	blockDefault,
	chevronLeft,
	chevronRight,
	help,
	home,
	Icon,
	settings,
} from '@wordpress/icons';

/**
 * Internal dependencies
 */
import Blocks from './blocks';
import Dashboard from './dashboard';
import GetStarted from './get-started';
import Settings from './settings';
import './admin.scss';

// Sidebar groups. A group without a heading sits at the top.
const NAV = [
	{
		items: [
			{
				id: 'dashboard',
				label: __( 'Dashboard', 'icon-list' ),
				icon: home,
				Component: Dashboard,
			},
			{
				id: 'get-started',
				label: __( 'Get started', 'icon-list' ),
				icon: help,
				Component: GetStarted,
			},
		],
	},
	{
		heading: __( 'Build', 'icon-list' ),
		items: [
			{
				id: 'blocks',
				label: __( 'Blocks', 'icon-list' ),
				icon: blockDefault,
				Component: Blocks,
			},
		],
	},
	{
		heading: __( 'Manage', 'icon-list' ),
		items: [
			{
				id: 'settings',
				label: __( 'Settings', 'icon-list' ),
				icon: settings,
				Component: Settings,
			},
		],
	},
];

const SCREENS = NAV.flatMap( ( { items } ) => items );

const COLLAPSED_KEY = 'doil-admin-sidebar-collapsed';

const screenFromHash = () =>
	SCREENS.find( ( { id } ) => `#/${ id }` === window.location.hash ) ??
	SCREENS[ 0 ];

const readCollapsed = () => {
	try {
		return window.localStorage.getItem( COLLAPSED_KEY ) === '1';
	} catch {
		return false;
	}
};

const writeCollapsed = ( value ) => {
	try {
		window.localStorage.setItem( COLLAPSED_KEY, value ? '1' : '0' );
	} catch {
		// The sidebar simply starts expanded next time.
	}
};

/**
 * The admin page.
 *
 * @return {Element} Page content.
 */
function App() {
	const [ screen, setScreen ] = useState( screenFromHash );
	const [ isCollapsed, setCollapsed ] = useState( readCollapsed );
	const { Component } = screen;
	const name = __( 'Icon List', 'icon-list' );

	useEffect( () => {
		const onHashChange = () => {
			setScreen( screenFromHash() );
			window.scrollTo( 0, 0 );
		};
		window.addEventListener( 'hashchange', onHashChange );
		return () => window.removeEventListener( 'hashchange', onHashChange );
	}, [] );

	return (
		<div className={ `doil-app${ isCollapsed ? ' is-collapsed' : '' }` }>
			<div className="doil-app__sidebar">
				<div className="doil-app__brand">{ name }</div>
				<nav aria-label={ name }>
					{ NAV.map( ( { heading, items } ) => (
						<div
							className="doil-app__nav-group"
							key={ items[ 0 ].id }
						>
							{ heading && (
								<h2 className="doil-app__nav-heading">
									{ heading }
								</h2>
							) }
							{ items.map( ( { id, label, icon } ) => (
								<a
									key={ id }
									href={ `#/${ id }` }
									className="doil-app__link"
									title={ isCollapsed ? label : undefined }
									aria-label={ label }
									aria-current={
										screen.id === id ? 'page' : undefined
									}
								>
									<Icon icon={ icon } />
									<span className="doil-app__link-label">
										{ label }
									</span>
								</a>
							) ) }
						</div>
					) ) }
				</nav>
				<Button
					className="doil-app__collapse"
					icon={ isCollapsed ? chevronRight : chevronLeft }
					label={
						isCollapsed
							? __( 'Expand sidebar', 'icon-list' )
							: __( 'Collapse sidebar', 'icon-list' )
					}
					aria-expanded={ ! isCollapsed }
					onClick={ () => {
						writeCollapsed( ! isCollapsed );
						setCollapsed( ! isCollapsed );
					} }
				/>
			</div>
			<div className="doil-app__content">
				<Component />
			</div>
		</div>
	);
}

const container = document.getElementById( 'doil-settings' );

if ( container ) {
	createRoot( container ).render( <App /> );
}
