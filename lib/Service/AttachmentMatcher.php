<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailDraftAttachmentsFix\Service;

class AttachmentMatcher {
	private const ON_MAIL_SERVER = ['message-attachment', 'message-attachment-inline'];

	/**
	 * Refer to stored copies instead of attachments of a message on the mail server
	 *
	 * @param array $stored Mail's LocalAttachment objects of the draft
	 * @param array $attachments The attachments that the editor sent
	 * @return array The attachments to save
	 */
	public static function useStored(array $stored, array $attachments): array {
		foreach ($attachments as $i => $attachment) {
			$fileName = $attachment['fileName'] ?? null;
			if ($fileName === null || !in_array($attachment['type'] ?? null, self::ON_MAIL_SERVER, true)) {
				continue;
			}
			foreach ($stored as $j => $copy) {
				if ($copy->getFileName() === $fileName) {
					$attachments[$i] = ['type' => 'local', 'id' => $copy->getId()];
					// Each copy can only stand in for one attachment
					unset($stored[$j]);
					break;
				}
			}
		}
		return $attachments;
	}
}
