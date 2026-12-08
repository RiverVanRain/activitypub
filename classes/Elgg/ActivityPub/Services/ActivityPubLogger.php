<?php

/**
 * ActivityPub
 * @author Nikolai Shcherbin
 * @license GNU Affero General Public License version 3
 * @copyright (c) Nikolai Shcherbin 2024
 * @link https://wzm.me
 **/

namespace Elgg\ActivityPub\Services;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;

/**
 * Centralized ActivityPub logger.
 *
 */
class ActivityPubLogger
{

	private const LOG_DIR = 'activitypub/logs/';

	/**
	 * Log type => [plugin setting name, log file basename].
	 */
	private const TYPES = [
		'activity' => ['log_activity_error', 'log_activity_error'],
		'inbox' => ['log_general_inbox_error', 'log_general_inbox_error'],
		'signature' => ['log_error_signature', 'log_error_signature'],
	];

	/**
	 * Check whether logging of the given type is enabled.
	 *
	 * @param string $type One of: activity, inbox, signature
	 *
	 * @return bool
	 */
	public function isEnabled(string $type): bool
	{
		if (!isset(self::TYPES[$type])) {
			return false;
		}

		return (bool) elgg_get_plugin_setting(self::TYPES[$type][0], 'activitypub');
	}

	/**
	 * Write a message to the ActivityPub log file for the given type.
	 *
	 * The setting is checked internally; callers may still check
	 * isEnabled() first to avoid building expensive messages.
	 *
	 * @param string $message Log message
	 * @param string $type    One of: activity, inbox, signature
	 *
	 * @return void
	 */
	public function log(string $message, string $type = 'activity'): void
	{
		if (!$this->isEnabled($type)) {
			return;
		}

		$log_file = elgg_get_data_path() . self::LOG_DIR . self::TYPES[$type][1];

		$log = new Logger('ActivityPub');
		$log->pushHandler(new StreamHandler($log_file, Logger::WARNING));

		$log->warning($message);
	}
}
