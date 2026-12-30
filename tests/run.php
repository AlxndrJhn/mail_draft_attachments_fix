<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use OCA\MailDraftAttachmentsFix\Service\AttachmentMatcher;

require __DIR__ . '/../lib/Service/AttachmentMatcher.php';

class Copy {
	public function __construct(private int $id, private string $name) {
	}
	public function getId(): int {
		return $this->id;
	}
	public function getFileName(): string {
		return $this->name;
	}
}

function check(string $name, mixed $expected, mixed $actual): void {
	if ($expected !== $actual) {
		echo "FAIL $name\n", var_export($actual, true), "\n";
		exit(1);
	}
	echo "ok   $name\n";
}

$remote = fn (string $name, string $type = 'message-attachment'): array => ['type' => $type, 'id' => '2', 'fileName' => $name, 'uid' => 5];
$local = fn (int $id): array => ['type' => 'local', 'id' => $id];

check('uses the stored copy', [$local(7)], AttachmentMatcher::useStored([new Copy(7, 'a.pdf')], [$remote('a.pdf')]));
check('uses the stored copy of inline images', [$local(7)], AttachmentMatcher::useStored([new Copy(7, 'a.png')], [$remote('a.png', 'message-attachment-inline')]));
check('uses each copy once', [$local(7), $local(8), $remote('a.pdf')], AttachmentMatcher::useStored([new Copy(7, 'a.pdf'), new Copy(8, 'a.pdf')], [$remote('a.pdf'), $remote('a.pdf'), $remote('a.pdf')]));
check('keeps attachments without a copy', [$remote('b.pdf')], AttachmentMatcher::useStored([new Copy(7, 'a.pdf')], [$remote('b.pdf')]));
$others = [$local(9), ['type' => 'cloud', 'fileName' => 'a.pdf'], ['type' => 'message', 'id' => 3, 'fileName' => 'a.pdf'], ['type' => 'message-attachment']];
check('keeps other attachments', $others, AttachmentMatcher::useStored([new Copy(7, 'a.pdf')], $others));
check('first save has no copies', [$remote('a.pdf')], AttachmentMatcher::useStored([], [$remote('a.pdf')]));
