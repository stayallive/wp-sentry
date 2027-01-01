<?php

/**
 * php-scoper does not know about symbols added in newer PHP versions and treats them as symbols from our vendor.
 *
 * For classes this means checks like `instanceof UnitEnum` never match. For functions it also adds a global function that
 * calls a prefixed function that does not exist, code from other plugins using `function_exists()` to detect the native
 * function will find ours and crash when calling it.
 */

echo "\n";
echo "=> Fixing issues with native PHP symbols being prefixed by php-scoper...\n";

$symbols = [ 'curl_share_init_persistent', 'UnitEnum', 'BackedEnum' ];

$vendor_path   = __DIR__ . '/../build/vendor';
$autoload_path = "{$vendor_path}/scoper-autoload.php";

$autoload = file_get_contents( $autoload_path );

foreach ( $symbols as $symbol ) {
	$autoload = preg_replace( "/if \(!function_exists\('{$symbol}'\)\) \{\n.*?\n\}\n/s", '', $autoload );
}

echo " > Fixing {$autoload_path}\n";

file_put_contents( $autoload_path, $autoload );

$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( "{$vendor_path}/sentry/sentry/src", FilesystemIterator::SKIP_DOTS ) );

foreach ( $files as $file ) {
	$contents = file_get_contents( $file );
	$fixed    = preg_replace( '/WPSentry\\\\{1,2}ScopedVendor\\\\{1,2}(' . implode( '|', $symbols ) . ')\b/', '$1', $contents );

	if ( $fixed !== $contents ) {
		echo " > Fixing {$file}\n";

		file_put_contents( $file, $fixed );
	}
}
