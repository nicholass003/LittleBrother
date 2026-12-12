<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2225;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Sound\SoundDataEvent;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Enum\SoundDataEventType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\ClientboundUpdateSoundDataPacket;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

/**
 * Since v2225 the packet carries exactly ONE event (a variant) instead of the seven per-type copies.
 * The decoded event is stored in the matching *Event property of the packet; on encode, exactly one of them must be set.
 */
class ClientboundUpdateSoundDataCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : ClientboundUpdateSoundDataPacket{
        $pk = new ClientboundUpdateSoundDataPacket();
        $pk->serverSoundHandle = LE::readUnsignedLong($in);

        $event = $codec->read(SoundDataEvent::class, $in);
        match($event->type){
            SoundDataEventType::STOP => $pk->stopEvent = $event,
            SoundDataEventType::SET_VOLUME => $pk->volumeEvent = $event,
            SoundDataEventType::SET_PITCH => $pk->pitchEvent = $event,
            SoundDataEventType::FADE => $pk->fadeEvent = $event,
            SoundDataEventType::SEEK_TO => $pk->seekToEvent = $event,
            SoundDataEventType::PAUSE => $pk->pauseEvent = $event,
            SoundDataEventType::RESUME => $pk->resumeEvent = $event,
        };

        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof ClientboundUpdateSoundDataPacket);

        $events = array_values(array_filter([
            $pk->stopEvent,
            $pk->volumeEvent,
            $pk->pitchEvent,
            $pk->fadeEvent,
            $pk->seekToEvent,
            $pk->pauseEvent,
            $pk->resumeEvent
        ], static fn(?SoundDataEvent $e) : bool => $e !== null));

        if(count($events) !== 1){
            throw new \InvalidArgumentException("ClientboundUpdateSoundDataPacket (v2225) requires exactly one sound data event, got " . count($events));
        }

        LE::writeUnsignedLong($out, $pk->serverSoundHandle);
        $codec->write(SoundDataEvent::class, $out, $events[0]);
    }
}