<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Education\EducationSettingsAgentCapabilities;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Education\EducationSettingsExternalLinkSettings;

final class EducationSettingsPacket implements Packet{

    public const ID = PacketIds::EDUCATION_SETTINGS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $codeBuilderDefaultUri;
    /** @since v407 */
    public string $codeBuilderTitle = "";
    /** @since v407 */
    public bool $canResizeCodeBuilder = false;
    /** @since v465 */
    public bool $disableLegacyTitleBar = false;
    /** @since v465 */
    public string $postProcessFilter = "";
    /** @since v465 */
    public string $screenshotBorderResourcePath = "";
    /** @since v465 */
    public ?EducationSettingsAgentCapabilities $agentCapabilities = null;
    /** @since v407 */
    public ?string $codeBuilderOverrideUri = null;
    public bool $hasQuiz;
    /** @since v465 */
    public ?EducationSettingsExternalLinkSettings $linkSettings = null;
}