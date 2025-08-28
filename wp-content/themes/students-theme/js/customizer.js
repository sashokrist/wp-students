/* global wp, jQuery */
/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {

	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute',
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					clip: 'auto',
					position: 'relative',
				} );
				$( '.site-title a, .site-description' ).css( {
					color: to,
				} );
			}
		} );
	} );

	// Primary color
	wp.customize( 'primary_color', function( value ) {
		value.bind( function( to ) {
			// Update CSS custom property
			document.documentElement.style.setProperty( '--primary-color', to );
			
			// Update specific elements
			$( '.read-more-link, .stat-item' ).css( 'background', 'linear-gradient(135deg, ' + to + ' 0%, ' + wp.customize( 'secondary_color' ).get() + ' 100%)' );
			$( '.quick-actions-list a:hover, .social-link:hover' ).css( 'background', to );
			$( '.widget-title, .student-item, .student-meta' ).css( 'border-left-color', to );
			$( '.student-meta strong' ).css( 'color', to );
		} );
	} );

	// Secondary color
	wp.customize( 'secondary_color', function( value ) {
		value.bind( function( to ) {
			// Update CSS custom property
			document.documentElement.style.setProperty( '--secondary-color', to );
			
			// Update gradient backgrounds
			$( '.site-header, .read-more-link, .stat-item' ).css( 'background', 'linear-gradient(135deg, ' + wp.customize( 'primary_color' ).get() + ' 0%, ' + to + ' 100%)' );
		} );
	} );

	// Footer text
	wp.customize( 'footer_text', function( value ) {
		value.bind( function( to ) {
			$( '.copyright p' ).html( to );
		} );
	} );

	// Contact information
	wp.customize( 'contact_address', function( value ) {
		value.bind( function( to ) {
			$( '.contact-info p:first-child' ).html( '<strong>Address:</strong><br>' + to );
		} );
	} );

	wp.customize( 'contact_phone', function( value ) {
		value.bind( function( to ) {
			$( '.contact-info p:nth-child(2)' ).html( '<strong>Phone:</strong><br><a href="tel:' + to + '">' + to + '</a>' );
		} );
	} );

	wp.customize( 'contact_email', function( value ) {
		value.bind( function( to ) {
			$( '.contact-info p:nth-child(3)' ).html( '<strong>Email:</strong><br><a href="mailto:' + to + '">' + to + '</a>' );
		} );
	} );

} )( jQuery );
