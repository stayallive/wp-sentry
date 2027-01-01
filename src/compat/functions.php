<?php

namespace Sentry;

/**
 * These functions were removed in version 5 of the Sentry PHP SDK, we keep them to not crash sites with custom code that still uses them.
 */

if ( ! function_exists( 'Sentry\\configureScope' ) ) {
	/**
	 * Calls the given callback passing to it the current scope.
	 *
	 * @deprecated 9.0.0 Will be removed in 10.0.0, use `\Sentry\configureIsolationScope()` instead.
	 *
	 * @param callable $callback
	 */
	function configureScope( callable $callback ): void {
		// This function can be called before WordPress is loaded
		if ( function_exists( '_deprecated_function' ) ) {
			_deprecated_function( '\Sentry\configureScope', '9.0.0', '\Sentry\configureIsolationScope()' );
		}

		configureIsolationScope( $callback );
	}
}

if ( ! function_exists( 'Sentry\\withScope' ) ) {
	/**
	 * Calls the given callback with a new scope that is only used for the duration of the callback.
	 *
	 * @deprecated 9.0.0 Will be removed in 10.0.0, use `\Sentry\withIsolationScope()` instead.
	 *
	 * @param callable $callback
	 *
	 * @return mixed The return value of the callback
	 */
	function withScope( callable $callback ) {
		// This function can be called before WordPress is loaded
		if ( function_exists( '_deprecated_function' ) ) {
			_deprecated_function( '\Sentry\withScope', '9.0.0', '\Sentry\withIsolationScope()' );
		}

		return withIsolationScope( $callback );
	}
}
