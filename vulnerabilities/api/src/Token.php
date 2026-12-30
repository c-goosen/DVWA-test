<?php

namespace Src;

use OpenApi\Attributes as OAT;

#[OAT\Schema(required: ['token'])]
class Token {
	private const ENCRYPTION_CIPHER = "aes-128-gcm";
	# The key was previously hard-coded in the source ("Paintbrush") and is
	# public, so it must never be used to sign or check tokens. The key now
	# comes from the environment (set during setup), and tokens made with
	# the old hard-coded key are rejected.
	private const KEY_ENV = "DVWA_API_TOKEN_KEY";

    # Not sure if this is needed
    #[OAT\Property(example: "11111")]
	public string $token;

	private string $secret;
	private int $expires;

	# Returns the encryption key, or null if no key is configured. Fail
	# closed: a server without a configured key issues no working tokens.
	private static function encryption_key() {
		$key = getenv(self::KEY_ENV);
		if ($key !== false && $key !== "") {
			return $key;
		}
		return null;
	}

	public function __construct () {
	}

	private static function encrypt($cleartext) {
		$key = self::encryption_key();
		if ($key === null) {
			return false;
		}
		$ivlen = openssl_cipher_iv_length(self::ENCRYPTION_CIPHER);
		$iv = openssl_random_pseudo_bytes($ivlen);
		$ciphertext = openssl_encrypt($cleartext, self::ENCRYPTION_CIPHER, $key, $options=0, $iv, $tag);
		$ret = base64_encode ($tag . ":::::" . $iv . ":::::" . $ciphertext);
		return $ret;
	}

	private static function decrypt($ciphertext) {
		$key = self::encryption_key();
		if ($key === null) {
			return false;
		}
		$str = base64_decode ($ciphertext);
		$bits = explode (":::::", $str);
		if (count ($bits) != 3) {
			return false;
		}
		$value = $bits[2];
		$iv = $bits[1];
		$tag = $bits[0];
		# OpenSSL only checks the number of tag bytes it is given, and AES-GCM is
		# malleable: with a truncated tag an attacker holding an old token can
		# flip ciphertext bits and brute-force the remaining tag values. PHP does
		# not validate tag length for the caller, so require the full 16-byte GCM
		# authentication tag here before verifying.
		if (strlen($tag) !== 16) {
			return false;
		}
		$cleartext = openssl_decrypt($value, self::ENCRYPTION_CIPHER, $key, $options=0, $iv, $tag);
		return $cleartext;
	}
	public function create_token($secret, $expires) {
		$token = self::encrypt (json_encode (array (
						"secret" => $secret,
						"expires" => $expires,
					)));
		return $token;
	}

	public function decrypt_token($token) {
		$decrypted = self::decrypt($token);

		if ($decrypted === false) {
			return false;
		}

		$token = json_decode ($decrypted, true);
		return $token;
	}
}

?>
