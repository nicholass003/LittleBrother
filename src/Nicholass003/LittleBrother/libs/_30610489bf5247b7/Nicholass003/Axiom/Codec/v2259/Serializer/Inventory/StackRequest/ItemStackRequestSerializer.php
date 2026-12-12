<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\v2259\Serializer\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\BeaconPaymentStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftingConsumeInputStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftDiscPressStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftingCreateSpecificResultStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeOptionalStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CreativeCreateStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DeprecatedCraftingNonImplementedStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DeprecatedCraftingResultsStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DestroyStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\DropStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\GrindstoneStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\LabTableCombineStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\LoomStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\MineBlockStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\PlaceStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\SwapStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\TakeStackRequestAction;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Enum\ItemStackRequestActionType;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;

class ItemStackRequestSerializer implements SerializerInterface{
	use StatelessForkable;

	/** @since v2225 wire id 18 is the disc press action, the two deprecated actions follow it */
	private const WIRE_DISC_PRESS = 18;
	private const WIRE_NON_IMPLEMENTED = 19;
	private const WIRE_RESULTS = 20;

	private static function typeFromWire(int $wire) : ItemStackRequestActionType{
		return match($wire){
			self::WIRE_DISC_PRESS => ItemStackRequestActionType::CRAFTING_DISC_PRESS,
			self::WIRE_NON_IMPLEMENTED => ItemStackRequestActionType::CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING,
			self::WIRE_RESULTS => ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING,
			default => ItemStackRequestActionType::safe($wire)
		};
	}

	private static function wireFromType(ItemStackRequestActionType $type) : int{
		return match($type){
			ItemStackRequestActionType::CRAFTING_DISC_PRESS => self::WIRE_DISC_PRESS,
			ItemStackRequestActionType::CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING => self::WIRE_NON_IMPLEMENTED,
			ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING => self::WIRE_RESULTS,
			default => $type->value
		};
	}

    public function read(ByteBufferReader $in, CodecType $codec) : ItemStackRequest{
        $requestId = VarInt::readSignedInt($in);

        $size = VarInt::readUnsignedInt($in);
        $actions = [];

        for($i = 0; $i < $size; $i++){
            VarInt::readUnsignedInt($in); // outer type id, implied by the inner one
            $rawType = Byte::readUnsigned($in);
            $type = self::typeFromWire($rawType);
            $actions[] = match($type){
                ItemStackRequestActionType::TAKE => $codec->read(TakeStackRequestAction::class, $in),
                ItemStackRequestActionType::PLACE => $codec->read(PlaceStackRequestAction::class, $in),
                ItemStackRequestActionType::SWAP => $codec->read(SwapStackRequestAction::class, $in),
                ItemStackRequestActionType::DROP => $codec->read(DropStackRequestAction::class, $in),
                ItemStackRequestActionType::DESTROY => $codec->read(DestroyStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_CONSUME_INPUT => $codec->read(CraftingConsumeInputStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_CREATE_SPECIFIC_RESULT => $codec->read(CraftingCreateSpecificResultStackRequestAction::class, $in),
                ItemStackRequestActionType::LAB_TABLE_COMBINE => $codec->read(LabTableCombineStackRequestAction::class, $in),
                ItemStackRequestActionType::BEACON_PAYMENT => $codec->read(BeaconPaymentStackRequestAction::class, $in),
                ItemStackRequestActionType::MINE_BLOCK => $codec->read(MineBlockStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_RECIPE => $codec->read(CraftRecipeStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_RECIPE_AUTO => $codec->read(CraftRecipeAutoStackRequestAction::class, $in),
                ItemStackRequestActionType::CREATIVE_CREATE => $codec->read(CreativeCreateStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_RECIPE_OPTIONAL => $codec->read(CraftRecipeOptionalStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_GRINDSTONE => $codec->read(GrindstoneStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_LOOM => $codec->read(LoomStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_DISC_PRESS => $codec->read(CraftDiscPressStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING => $codec->read(DeprecatedCraftingNonImplementedStackRequestAction::class, $in),
                ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING => $codec->read(DeprecatedCraftingResultsStackRequestAction::class, $in),
                default => throw new \RuntimeException("Unhandled item stack request action type $rawType"),
            };
        }

        $filterStrings = CodecHelper::readList($in, fn($in) => CodecHelper::readString($in));
        $filterStringCause = LE::readSignedInt($in);

        return new ItemStackRequest($requestId, $actions, $filterStrings, $filterStringCause);
    }

    public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
        assert($data instanceof ItemStackRequest);

        VarInt::writeSignedInt($out, $data->requestId);

        VarInt::writeUnsignedInt($out, count($data->actions));

        foreach($data->actions as $action){
            $wire = self::wireFromType($action->type);
            // outer ids skip the two removed legacy actions (7 and 8)
            VarInt::writeUnsignedInt($out, $wire < 7 ? $wire : $wire - 2);
            Byte::writeUnsigned($out, $wire);
            match($action->type){
                ItemStackRequestActionType::TAKE => $codec->write(TakeStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::PLACE => $codec->write(PlaceStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::SWAP => $codec->write(SwapStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::DROP => $codec->write(DropStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::DESTROY => $codec->write(DestroyStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_CONSUME_INPUT => $codec->write(CraftingConsumeInputStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_CREATE_SPECIFIC_RESULT => $codec->write(CraftingCreateSpecificResultStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::LAB_TABLE_COMBINE => $codec->write(LabTableCombineStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::BEACON_PAYMENT => $codec->write(BeaconPaymentStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::MINE_BLOCK => $codec->write(MineBlockStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_RECIPE => $codec->write(CraftRecipeStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_RECIPE_AUTO => $codec->write(CraftRecipeAutoStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CREATIVE_CREATE => $codec->write(CreativeCreateStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_RECIPE_OPTIONAL => $codec->write(CraftRecipeOptionalStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_GRINDSTONE => $codec->write(GrindstoneStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_LOOM => $codec->write(LoomStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_DISC_PRESS => $codec->write(CraftDiscPressStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING => $codec->write(DeprecatedCraftingNonImplementedStackRequestAction::class, $out, $action),
                ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING => $codec->write(DeprecatedCraftingResultsStackRequestAction::class, $out, $action),
                default => throw new \InvalidArgumentException("Unhandled item stack request action type " . $action->type->name),
            };
        }

        CodecHelper::writeList($out, $data->filterStrings, fn($out, $s) => CodecHelper::writeString($out, $s));
        LE::writeSignedInt($out, $data->filterStringCause);
    }
}