<?php

use Sentry\Breadcrumb;
use Sentry\CheckInStatus;
use Sentry\ClientInterface;
use Sentry\Event;
use Sentry\EventHint;
use Sentry\EventId;
use Sentry\Integration\IntegrationInterface;
use Sentry\MonitorConfig;
use Sentry\SentrySdk;
use Sentry\Severity;
use Sentry\State\BreadcrumbRecorder;
use Sentry\State\HubInterface;
use Sentry\State\Scope;
use Sentry\Tracing\Span;
use Sentry\Tracing\Transaction;
use Sentry\Tracing\TransactionContext;

/**
 * Exposes the Hub API from version 4 of the Sentry PHP SDK on top of the scopes used by version 5.
 *
 * @deprecated 9.0.0 Will be removed in 10.0.0 together with `wp_sentry_safe()`, use the `\Sentry\*` functions instead.
 *
 * @internal This class is not part of the public API and may be removed or changed at any time.
 */
final class WP_Sentry_Hub implements HubInterface {
	public function getClient(): ?ClientInterface {
		return SentrySdk::getClient();
	}

	public function getLastEventId(): ?EventId {
		return SentrySdk::getLastEventId();
	}

	public function pushScope(): Scope {
		return SentrySdk::pushIsolationScope();
	}

	public function popScope(): bool {
		return SentrySdk::popIsolationScope();
	}

	public function withScope( callable $callback ) {
		return \Sentry\withIsolationScope( $callback );
	}

	public function configureScope( callable $callback ): void {
		\Sentry\configureIsolationScope( $callback );
	}

	public function bindClient( ClientInterface $client ): void {
		SentrySdk::getIsolationScope()->setClient( $client );
	}

	public function captureMessage( string $message, ?Severity $level = null, ?EventHint $hint = null ): ?EventId {
		return \Sentry\captureMessage( $message, $level, $hint );
	}

	public function captureException( Throwable $exception, ?EventHint $hint = null ): ?EventId {
		return \Sentry\captureException( $exception, $hint );
	}

	public function captureEvent( Event $event, ?EventHint $hint = null ): ?EventId {
		return \Sentry\captureEvent( $event, $hint );
	}

	public function captureLastError( ?EventHint $hint = null ): ?EventId {
		return \Sentry\captureLastError( $hint );
	}

	public function addBreadcrumb( Breadcrumb $breadcrumb ): bool {
		$scope = SentrySdk::getIsolationScope();

		return BreadcrumbRecorder::record( SentrySdk::getClient( $scope ), $scope, $breadcrumb );
	}

	public function captureCheckIn( string $slug, CheckInStatus $status, $duration = null, ?MonitorConfig $monitorConfig = null, ?string $checkInId = null ): ?string {
		return \Sentry\captureCheckIn( $slug, $status, $duration, $monitorConfig, $checkInId );
	}

	public function getIntegration( string $className ): ?IntegrationInterface {
		return SentrySdk::getClient()->getIntegration( $className );
	}

	public function startTransaction( TransactionContext $context, array $customSamplingContext = [] ): Transaction {
		return \Sentry\startTransaction( $context, $customSamplingContext );
	}

	public function getTransaction(): ?Transaction {
		return SentrySdk::getIsolationScope()->getTransaction();
	}

	public function getSpan(): ?Span {
		return SentrySdk::getIsolationScope()->getSpan();
	}

	public function setSpan( ?Span $span ): HubInterface {
		SentrySdk::getIsolationScope()->setSpan( $span );

		return $this;
	}
}
