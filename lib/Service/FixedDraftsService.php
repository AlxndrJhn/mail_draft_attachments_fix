<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailDraftAttachmentsFix\Service;

use OCA\Mail\Db\LocalMessage;
use OCA\Mail\Service\DraftsService;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\Server;
use Psr\Log\LoggerInterface;

/**
 * The parameters are variadic, so that this class stays compatible if Mail adds some
 */
class FixedDraftsService extends DraftsService {
	private const MESSAGE = 1;
	private const ATTACHMENTS = 5;

	public function updateMessage(...$args): LocalMessage {
		$message = $args[self::MESSAGE] ?? null;
		$attachments = $args[self::ATTACHMENTS] ?? null;
		if ($message instanceof LocalMessage && is_array($attachments)) {
			$args[self::ATTACHMENTS] = AttachmentMatcher::useStored($message->getAttachments() ?? [], $attachments);
		}
		return parent::updateMessage(...$args);
	}

	public function handleDraft(...$args): void {
		try {
			parent::handleDraft(...$args);
		} catch (DoesNotExistException $e) {
			// The draft to replace is already gone, so there is nothing left to delete.
			// Failing here would leave an orphaned draft and show an error.
			Server::get(LoggerInterface::class)->info('The draft to replace no longer exists', [
				'app' => 'mail_draft_attachments_fix',
				'exception' => $e,
			]);
		}
	}
}
