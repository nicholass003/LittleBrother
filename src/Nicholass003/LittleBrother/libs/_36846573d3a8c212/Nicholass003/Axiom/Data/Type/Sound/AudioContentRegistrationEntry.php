<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Sound;

/** @since v2225 */
final class AudioContentRegistrationEntry{

    public function __construct(
        public readonly string $audioContentId,
        public readonly string $sharedMetadata,
        public readonly string $serverContent,
        public readonly string $playbackContent
    ){}
}