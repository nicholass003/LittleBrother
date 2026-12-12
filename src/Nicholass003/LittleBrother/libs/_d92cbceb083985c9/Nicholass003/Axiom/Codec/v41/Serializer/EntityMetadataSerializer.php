<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\v41\Serializer;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\LegacyBinaryStreamHelper as Binary;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\MetadataProperty;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\LE;

/**
 * Entries of [type << 5 | index][value], ended by 0x7f. Unlike the packets, values are little endian.
 *
 * Reference: PocketMine-MP 05530bedc, utils/Binary.php writeMetadata()
 *
 * @since v41
 */
class EntityMetadataSerializer implements SerializerInterface{
    use StatelessForkable;

    private const END = 0x7f;

    public function read(ByteBufferReader $in, CodecType $codec) : EntityMetadata{
        $properties = [];
        while(($header = Binary::readByte($in)) !== self::END){
            $type = $header >> 5;
            $value = match($type){
                MetadataProperty::TYPE_BYTE => Binary::readByte($in),
                MetadataProperty::TYPE_SHORT => LE::readSignedShort($in),
                MetadataProperty::TYPE_INT => LE::readSignedInt($in),
                MetadataProperty::TYPE_FLOAT => LE::readFloat($in),
                MetadataProperty::TYPE_STRING => $in->readByteArray(LE::readUnsignedShort($in)),
                MetadataProperty::TYPE_SLOT => [LE::readSignedShort($in), Binary::readByte($in), LE::readSignedShort($in)],
                MetadataProperty::TYPE_POSITION => [LE::readSignedInt($in), LE::readSignedInt($in), LE::readSignedInt($in)],
                default => throw new DataDecodeException("Unknown metadata type $type")
            };
            $properties[] = new MetadataProperty($header & 0x1f, $type, $value);
        }
        return new EntityMetadata($properties);
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof EntityMetadata);
        foreach($data->properties as $property){
            $header = ($property->type << 5) | $property->index;
            if($property->index < 0 || $property->index > 0x1f || $header === self::END){
                throw new \InvalidArgumentException("Metadata index $property->index cannot be written");
            }
            Binary::writeByte($out, $header);
            $value = $property->value;
            switch($property->type){
                case MetadataProperty::TYPE_BYTE:
                    Binary::writeByte($out, $value);
                    break;
                case MetadataProperty::TYPE_SHORT:
                    LE::writeSignedShort($out, $value);
                    break;
                case MetadataProperty::TYPE_INT:
                    LE::writeSignedInt($out, $value);
                    break;
                case MetadataProperty::TYPE_FLOAT:
                    LE::writeFloat($out, $value);
                    break;
                case MetadataProperty::TYPE_STRING:
                    if(strlen($value) > 0xffff){
                        throw new \InvalidArgumentException("Metadata string is too long");
                    }
                    LE::writeUnsignedShort($out, strlen($value));
                    $out->writeByteArray($value);
                    break;
                case MetadataProperty::TYPE_SLOT:
                    LE::writeSignedShort($out, $value[0]);
                    Binary::writeByte($out, $value[1]);
                    LE::writeSignedShort($out, $value[2]);
                    break;
                case MetadataProperty::TYPE_POSITION:
                    LE::writeSignedInt($out, $value[0]);
                    LE::writeSignedInt($out, $value[1]);
                    LE::writeSignedInt($out, $value[2]);
                    break;
                default:
                    throw new \InvalidArgumentException("Unknown metadata type $property->type");
            }
        }
        Binary::writeByte($out, self::END);
    }
}