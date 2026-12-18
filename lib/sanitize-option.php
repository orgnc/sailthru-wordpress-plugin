<?php
/**
 * Keep the legacy option format, including literal ampersands and percent
 * sequences in API keys. HTML escaping still belongs at the output boundary.
 */
function sailthru_sanitize_option_text( $value ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	return str_replace( array( '"', "'" ), array( '&#34;', '&#39;' ), strip_tags( (string) $value ) );
}
