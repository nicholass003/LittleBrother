<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v107;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BoolGameRule;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\GameRulesChangedPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use function count;

class GameRulesChangedCodec implements Codec{

    public function decode(ByteBufferReader $in, CodecType $codec) : GameRulesChangedPacket{
        $pk = new GameRulesChangedPacket();
        for($i = 0, $count = LE::readUnsignedInt($in); $i < $count; ++$i){
            $name = CodecHelper::readString($in);
            $pk->gameRules[$name] = new BoolGameRule(CodecHelper::readBool($in), CodecHelper::readBool($in));
        }
        return $pk;
    }

    public function encode(ByteBufferWriter $out, Packet $pk, CodecType $codec) : void{
        assert($pk instanceof GameRulesChangedPacket);
        LE::writeUnsignedInt($out, count($pk->gameRules));
        foreach($pk->gameRules as $name => $rule){
            if(!$rule instanceof BoolGameRule){
                throw new \InvalidArgumentException("Protocols below 113 only support boolean game rules, got " . $rule::class);
            }
            CodecHelper::writeString($out, $name);
            CodecHelper::writeBool($out, $rule->value);
            CodecHelper::writeBool($out, $rule->isPlayerModifiable);
        }
    }
}