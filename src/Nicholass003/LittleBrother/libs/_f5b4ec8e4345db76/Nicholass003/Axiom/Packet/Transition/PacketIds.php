<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

/** @since v81 */
class PacketIds{

    private function __construct(){}

    public const LOGIN = 0x01;
    public const PLAY_STATUS = 0x02;
    public const SERVER_TO_CLIENT_HANDSHAKE = 0x03;
    public const CLIENT_TO_SERVER_HANDSHAKE = 0x04;
    public const DISCONNECT = 0x05;
    public const RESOURCE_PACKS_INFO = 0x06;
    public const RESOURCE_PACK_STACK = 0x07;
    public const RESOURCE_PACK_CLIENT_RESPONSE = 0x08;
    public const TEXT = 0x09;
    public const SET_TIME = 0x0a;
    public const START_GAME = 0x0b;
    public const ADD_PLAYER = 0x0c;
    public const ADD_ENTITY = 0x0d;
    public const REMOVE_ENTITY = 0x0e;
    public const ADD_ITEM_ENTITY = 0x0f;
    public const ADD_HANGING_ENTITY = 0x10;
    public const TAKE_ITEM_ENTITY = 0x11;
    public const MOVE_ENTITY = 0x12;
    public const MOVE_PLAYER = 0x13;
    public const RIDER_JUMP = 0x14;
    public const REMOVE_BLOCK = 0x15;
    public const UPDATE_BLOCK = 0x16;
    public const ADD_PAINTING = 0x17;
    public const EXPLODE = 0x18;
    public const LEVEL_SOUND_EVENT = 0x19;
    public const LEVEL_EVENT = 0x1a;
    public const BLOCK_EVENT = 0x1b;
    public const ENTITY_EVENT = 0x1c;
    public const MOB_EFFECT = 0x1d;
    public const UPDATE_ATTRIBUTES = 0x1e;
    public const MOB_EQUIPMENT = 0x1f;
    public const MOB_ARMOR_EQUIPMENT = 0x20;
    public const INTERACT = 0x21;
    public const BLOCK_PICK_REQUEST = 0x22;
    public const USE_ITEM = 0x23;
    public const PLAYER_ACTION = 0x24;
    public const ENTITY_FALL = 0x25;
    public const HURT_ARMOR = 0x26;
    public const SET_ENTITY_DATA = 0x27;
    public const SET_ENTITY_MOTION = 0x28;
    public const SET_ENTITY_LINK = 0x29;
    public const SET_HEALTH = 0x2a;
    public const SET_SPAWN_POSITION = 0x2b;
    public const ANIMATE = 0x2c;
    public const RESPAWN = 0x2d;
    public const DROP_ITEM = 0x2e;
    public const INVENTORY_ACTION = 0x2f;
    public const CONTAINER_OPEN = 0x30;
    public const CONTAINER_CLOSE = 0x31;
    public const CONTAINER_SET_SLOT = 0x32;
    public const CONTAINER_SET_DATA = 0x33;
    public const CONTAINER_SET_CONTENT = 0x34;
    public const CRAFTING_DATA = 0x35;
    public const CRAFTING_EVENT = 0x36;
    public const ADVENTURE_SETTINGS = 0x37;
    public const BLOCK_ENTITY_DATA = 0x38;
    public const PLAYER_INPUT = 0x39;
    public const FULL_CHUNK_DATA = 0x3a;
    public const SET_COMMANDS_ENABLED = 0x3b;
    public const SET_DIFFICULTY = 0x3c;
    public const CHANGE_DIMENSION = 0x3d;
    public const SET_PLAYER_GAME_TYPE = 0x3e;
    public const PLAYER_LIST = 0x3f;
    public const SIMPLE_EVENT = 0x40;
    public const EVENT = 0x41;
    public const SPAWN_EXPERIENCE_ORB = 0x42;
    public const CLIENTBOUND_MAP_ITEM_DATA = 0x43;
    public const MAP_INFO_REQUEST = 0x44;
    public const REQUEST_CHUNK_RADIUS = 0x45;
    public const CHUNK_RADIUS_UPDATED = 0x46;
    public const ITEM_FRAME_DROP_ITEM = 0x47;
    public const REPLACE_ITEM_IN_SLOT = 0x48;
    public const GAME_RULES_CHANGED = 0x49;
    public const CAMERA = 0x4a;
    public const ADD_ITEM = 0x4b;
    public const BOSS_EVENT = 0x4c;
    public const SHOW_CREDITS = 0x4d;
    public const AVAILABLE_COMMANDS = 0x4e;
    public const COMMAND_STEP = 0x4f;
    public const COMMAND_BLOCK_UPDATE = 0x50;
    public const UPDATE_TRADE = 0x51;
    public const UPDATE_EQUIP = 0x52;
    public const RESOURCE_PACK_DATA_INFO = 0x53;
    public const RESOURCE_PACK_CHUNK_DATA = 0x54;
    public const RESOURCE_PACK_CHUNK_REQUEST = 0x55;
    public const TRANSFER = 0x56;
    public const PLAY_SOUND = 0x57;
    public const STOP_SOUND = 0x58;
    public const SET_TITLE = 0x59;
    public const ADD_BEHAVIOR_TREE = 0x5a;
    public const STRUCTURE_BLOCK_UPDATE = 0x5b;
    public const SHOW_STORE_OFFER = 0x5c;
    public const PURCHASE_RECEIPT = 0x5d;
    public const BATCH = 0xfe;

    //gone before v113, only reachable through the wire id mapping
    public const PLAYER_FALL = 0x100;
    public const REPLACE_SELECTED_ITEM = 0x101;
    public const TELEMETRY_EVENT = 0x102;
}