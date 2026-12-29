<?php

if( isset( $_POST[ 'Upload' ] ) ) {
	// Where are we going to be writing to?
	$target_path  = DVWA_WEB_PAGE_TO_ROOT . "hackable/uploads/";
	$target_path .= bin2hex( random_bytes( 16 ) );

	// File information
	$uploaded_name = $_FILES[ 'uploaded' ][ 'name' ];
	$uploaded_ext  = substr( $uploaded_name, strrpos( $uploaded_name, '.' ) + 1);
	$uploaded_size = $_FILES[ 'uploaded' ][ 'size' ];
	$uploaded_tmp  = $_FILES[ 'uploaded' ][ 'tmp_name' ];
	$uploaded_type = is_uploaded_file( $uploaded_tmp ) ? ( getimagesize( $uploaded_tmp )[ 'mime' ] ?? '' ) : ''; // Read from the content, not from the client

	// Is it an image?
	if( ( strtolower( $uploaded_ext ) == "jpg" || strtolower( $uploaded_ext ) == "jpeg" || strtolower( $uploaded_ext ) == "png" ) &&
		( $uploaded_size < 100000 ) &&
		( $uploaded_type == "image/jpeg" || $uploaded_type == "image/png" ) ) {

		// Re-encode the image, so metadata, appended data and a PNG palette are not stored as they were sent
		if( $uploaded_type == "image/png" ) {
			$target_path .= '.png';
			$img   = imagecreatefrompng( $uploaded_tmp );
			$saved = $img && imagepalettetotruecolor( $img ) && imagesavealpha( $img, true ) && imagepng( $img, $target_path, 9 );
		}
		else {
			$target_path .= '.jpg';
			$img   = imagecreatefromjpeg( $uploaded_tmp );
			$saved = $img && imagejpeg( $img, $target_path, 100 );
		}

		// Did we write the image to the upload folder?
		if( !$saved ) {
			// No
			$html .= '<pre>Your image was not uploaded.</pre>';
		}
		else {
			// Yes!
			$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
		}
	}
	else {
		// Invalid file
		$html .= '<pre>Your image was not uploaded. We can only accept JPEG or PNG images.</pre>';
	}
}

?>
