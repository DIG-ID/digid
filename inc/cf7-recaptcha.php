<?php
/**
 * Load the Contact Form 7 reCAPTCHA v3 scripts only on pages that show a CF7 form.
 *
 * CF7 enqueues reCAPTCHA (and the request to google.com) on every page. Here it is
 * dequeued by default and enqueued again when a CF7 form is rendered. Both scripts load
 * in the footer, so a form rendered anywhere before wp_footer() (templates, page content,
 * the start-project modal) brings them back.
 *
 * @package digid
 */

/**
 * Dequeue the CF7 reCAPTCHA script after CF7 has enqueued it (priority 20).
 */
function digid_cf7_recaptcha_dequeue() {
	wp_dequeue_script( 'wpcf7-recaptcha' );
}
add_action( 'wp_enqueue_scripts', 'digid_cf7_recaptcha_dequeue', 21 );

/**
 * Enqueue it again when a CF7 form is rendered on the page.
 */
function digid_cf7_recaptcha_enqueue_with_form() {
	if ( wp_script_is( 'wpcf7-recaptcha', 'registered' ) ) {
		wp_enqueue_script( 'wpcf7-recaptcha' );
	}
}
add_action( 'wpcf7_shortcode_callback', 'digid_cf7_recaptcha_enqueue_with_form' );
