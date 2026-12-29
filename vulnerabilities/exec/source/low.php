<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Check Anti-CSRF token
	checkToken( $_REQUEST[ 'user_token' ] ?? '', $_SESSION[ 'session_token' ] ?? '', 'index.php', true );

	// Get input, false unless it is a valid IP address
	$target = filter_var( $_REQUEST[ 'ip' ], FILTER_VALIDATE_IP );

	if( $target === false ) { $cmd = 'ERROR: You have entered an invalid IP.'; }
	elseif( stristr( php_uname( 's' ), 'Windows NT' ) ) {
		// Windows
		$cmd = shell_exec( 'ping  ' . escapeshellarg( $target ) );
	}
	else {
		// *nix
		$cmd = shell_exec( 'ping  -c 4 ' . escapeshellarg( $target ) );
	}

	// Feedback for the end user
	$html .= "<pre>{$cmd}</pre>";
}

// Generate Anti-CSRF token
generateSessionToken();

?>
