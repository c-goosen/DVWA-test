<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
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

?>
