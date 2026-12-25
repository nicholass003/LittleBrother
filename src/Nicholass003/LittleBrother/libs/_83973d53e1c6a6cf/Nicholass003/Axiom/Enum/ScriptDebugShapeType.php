<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum ScriptDebugShapeType : int{
    use PacketIntEnumTrait;

    case LINE = 0;
    case BOX = 1;
    case SPHERE = 2;
    case CIRCLE = 3;
    case TEXT = 4;
    case ARROW = 5;
    /** @since v1001 */
    case CYLINDER = 6;
    /** @since v1001 */
    case PYRAMID = 7;
    /** @since v1001 */
    case ELLIPSOID = 8;
    /** @since v1001 */
    case CONE = 9;

    public const PAYLOAD_TYPE_NONE = 0;
    public const PAYLOAD_TYPE_ARROW = 1;
    public const PAYLOAD_TYPE_TEXT = 2;
    public const PAYLOAD_TYPE_BOX = 3;
    public const PAYLOAD_TYPE_LINE = 4;
    public const PAYLOAD_TYPE_CIRCLE_OR_SPHERE = 5;
    /** @since v1001 */
    public const PAYLOAD_TYPE_CYLINDER = 6;
    /** @since v1001 */
    public const PAYLOAD_TYPE_PYRAMID = 7;
    /** @since v1001 */
    public const PAYLOAD_TYPE_ELLIPSOID = 8;
    /** @since v1001 */
    public const PAYLOAD_TYPE_CONE = 9;

    public function getPayloadType() : int{
        return match($this){
            self::ARROW => self::PAYLOAD_TYPE_ARROW,
            self::TEXT => self::PAYLOAD_TYPE_TEXT,
            self::BOX => self::PAYLOAD_TYPE_BOX,
            self::LINE => self::PAYLOAD_TYPE_LINE,
            self::CIRCLE, self::SPHERE => self::PAYLOAD_TYPE_CIRCLE_OR_SPHERE,
            self::CYLINDER => self::PAYLOAD_TYPE_CYLINDER,
            self::PYRAMID => self::PAYLOAD_TYPE_PYRAMID,
            self::ELLIPSOID => self::PAYLOAD_TYPE_ELLIPSOID,
            self::CONE => self::PAYLOAD_TYPE_CONE
        };
    }
}