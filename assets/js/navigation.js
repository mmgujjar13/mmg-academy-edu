/**
 * Minimal navigation enhancement: toggles sub-menus on touch/click for
 * devices where :hover doesn't apply. No external dependencies.
 *
 * @package Academy_Edu
 */
( function () {
	'use strict';

	var nav = document.getElementById( 'site-navigation' );

	if ( ! nav ) {
		return;
	}

	var parents = nav.querySelectorAll( 'li' );

	parents.forEach( function ( item ) {
		var link = item.querySelector( 'a' );
		var subMenu = item.querySelector( '.sub-menu' );

		if ( ! subMenu || ! link ) {
			return;
		}

		link.addEventListener( 'click', function ( event ) {
			var isOpen = subMenu.classList.contains( 'is-open' );

			if ( ! isOpen ) {
				event.preventDefault();
				subMenu.classList.add( 'is-open' );
				subMenu.style.display = 'block';
			}
		} );
	} );
} )();
