#!/usr/bin/env php
<?php

/*
 * Copyright (c) 2024 - present nicholass003
 *        _      _           _                ___   ___ ____
 *       (_)    | |         | |              / _ \ / _ \___ \
 *  _ __  _  ___| |__   ___ | | __ _ ___ ___| | | | | | |__) |
 * | '_ \| |/ __| '_ \ / _ \| |/ _` / __/ __| | | | | | |__ <
 * | | | | | (__| | | | (_) | | (_| \__ \__ \ |_| | |_| |__) |
 * |_| |_|_|\___|_| |_|\___/|_|\__,_|___/___/\___/ \___/____/
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author  nicholass003
 * @link    https://github.com/nicholass003/
 *
 *
 */

declare(strict_types=1);

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\VarInt;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\errorhandler\ErrorToExceptionHandler;
use pocketmine\nbt\BigEndianNbtSerializer;
use pocketmine\nbt\LittleEndianNbtSerializer;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;

require __DIR__ . '/../vendor/autoload.php';

//map, written book, command block minecart and the results of the lab table, neither in the creative inventory nor in recipes
const HIDDEN_ITEMS = [358, 387, 443, 447, 449, 453];

//first protocol => blocks and items that the lists of the generated versions have, but the older versions do not
const LATER_IDS = [
	282 => [470],
	274 => [468, 469],
	137 => [84, 160, 176, 177, 241, 386, 387, 401, 402, 425, 446, 500, 501, 502, 503, 504, 505, 506, 507, 508, 509, 510, 511],
	113 => [205, 213, 214, 215, 216, 218, 219, 220, 221, 222, 223, 224, 225, 226, 227, 228, 229, 230, 231, 232, 233, 234, 235, 236, 237, 450, 452],
	92 => [119, 122, 130, 200, 201, 203, 206, 207, 208, 209, 240, 252, 368, 381, 426, 432, 433, 437, 441, 444, 445],
	91 => [137, 138, 168, 169, 188, 189, 399, 409, 422, 443]
];

const OCEAN_BIOMES = [40, 41, 42, 43, 44, 45, 46, 47]; //since 1.4

$opts = getopt('', ['config:', 'token:']);

$configPath = $opts['config'] ?? 'config.json';

if(!file_exists($configPath)){
	echo "ERROR: config file not found\n";
	exit(1);
}

$config = json_decode(file_get_contents($configPath), true);

if(!is_array($config)){
	echo "ERROR: invalid config.json\n";
	exit(1);
}

$versions = $config['versions'] ?? [];
$outDir = rtrim($config['out_dir'] ?? "resources/data/bedrock", "/");
$token = $opts['token'] ?? $config['token'] ?? null;

if(empty($versions)){
	echo "ERROR: No versions configured\n";
	exit(1);
}

echo "\n=== LittleBrother Protocol Data Generator ===\n\n";

foreach($versions as $protocol => $dataset){
	$protocol = (int) $protocol;

	if(is_array($dataset)){
		$bedrockBranch = $dataset["bedrock_data"] ?? null;
		$networkVersion = $dataset["network_data"] ?? null;
		$pocketMineTag = $dataset["pocketmine"] ?? null;
	}else{
		$bedrockBranch = $dataset;
		$networkVersion = preg_replace('/^bedrock-/', '', $dataset);
		$pocketMineTag = null;
	}

	echo "Protocol $protocol\n";

	$dir = "$outDir/$protocol";

	if(!is_dir($dir)){
		mkdir($dir, 0755, true);
	}

	$canonicalPath = "$dir/canonical_block_states.nbt";
	$metaPath = "$dir/block_state_meta_map.json";
	$requiredPath = "$dir/required_item_list.json";
	$dataDrivenPath = "$dir/data_driven_blocks.nbt";
	$biomeDefinitionsPath = "$dir/biome_definitions.nbt";
	$biomeIdMapPath = "$dir/biome_id_map.json";

	/*
	 * BEDROCK DATA (direct download)
	 */

	if($bedrockBranch !== null){
		// these clients get the whole block palette and the item ids of their version from the server
		if($protocol < 388){
			generateMetaPaletteData($protocol, $dir, $bedrockBranch, $pocketMineTag, $token);
		}

		if($protocol < 419){
			if(!file_exists($canonicalPath)){
				echo "  converting required_block_states\n";
				file_put_contents($canonicalPath, convertRequiredStatesToCanonical(
					githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/required_block_states.nbt", $token)
				));
			}
			if(!file_exists("$dir/block_id_map.json")){
				echo "  fetching block_id_map\n";
				file_put_contents(
					"$dir/block_id_map.json",
					githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/block_id_map.json", $token)
				);
			}
			if(!file_exists($requiredPath)){
				echo "  converting item_id_map\n";
				file_put_contents($requiredPath, encodeFixedItemList(
					fetchJson("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/item_id_map.json", $token),
					fetchJson("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/creativeitems.json", $token)
				));
			}
		}

		if(!file_exists($canonicalPath)){
			echo "  fetching canonical_block_states\n";
			file_put_contents(
				$canonicalPath,
				githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/canonical_block_states.nbt", $token)
			);
		}

		if(!file_exists($metaPath)){
			// does not exist before 1.19.10 (protocol 534)
			$metaMap = githubFetchOptional("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/block_state_meta_map.json", $token);
			echo $metaMap !== null ? "  fetching block_state_meta_map\n" : "  generating block_state_meta_map\n";
			file_put_contents($metaPath, $metaMap ?? json_encode(generateMetaMap($canonicalPath), JSON_THROW_ON_ERROR));
		}

		if(!file_exists($requiredPath)){
			echo "  fetching required_item_list\n";
			file_put_contents(
				$requiredPath,
				githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/required_item_list.json", $token)
			);
		}

		// only exists since 1.26.50 (protocol 2193)
		if(!file_exists($dataDrivenPath)){
			$dataDriven = githubFetchOptional("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/data_driven_blocks.nbt", $token);
			if($dataDriven !== null){
				echo "  fetching data_driven_blocks\n";
				file_put_contents($dataDrivenPath, $dataDriven);
			}else{
				echo "  data_driven_blocks not available for this version, skipping\n";
			}
		}

		// only exists up to 1.21.70 (protocol 786), later clients read another format
		if($protocol <= 786 && !file_exists($biomeDefinitionsPath)){
			echo "  fetching biome_definitions\n";
			file_put_contents(
				$biomeDefinitionsPath,
				githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/biome_definitions.nbt", $token)
			);
		}

		// newer clients are close enough to the server's version to know its biomes
		if($protocol < 844 && !file_exists($biomeIdMapPath)){
			// does not exist before 1.17.30 (protocol 465)
			$biomeIdMap = githubFetchOptional("https://raw.githubusercontent.com/axolotl-pm/BedrockData/$bedrockBranch/biome_id_map.json", $token);
			echo $biomeIdMap !== null ? "  fetching biome_id_map\n" : "  generating biome_id_map\n";
			file_put_contents(
				$biomeIdMapPath,
				$biomeIdMap ?? json_encode(array_diff(array_diff_key(generateBiomeIdMap(
					$biomeDefinitionsPath,
					githubFetch("https://raw.githubusercontent.com/axolotl-pm/BedrockData/bedrock-1.17.30/biome_id_map.json", $token)
				), $protocol < 313 ? ["bamboo_jungle" => true, "bamboo_jungle_hills" => true] : []), $protocol < 261 ? OCEAN_BIOMES : []), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
			);
		}

	}else{

		/*
		 * NETWORK DATA fallback
		 */

		if($networkVersion !== null){
			if(!file_exists($canonicalPath)){
				echo "  converting block_palette → canonical_block_states\n";

				$paletteData = githubFetch(
					"https://raw.githubusercontent.com/Kaooot/bedrock-network-data/master/release/$networkVersion/block_palette.nbt",
					$token
				);

				$canonicalData = convertPaletteToCanonical($paletteData);

				file_put_contents($canonicalPath, $canonicalData);
			}

			if(!file_exists($metaPath)){
				echo "  generating block_state_meta_map\n";
				file_put_contents(
					$metaPath,
					json_encode(generateMetaMap($canonicalPath), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
				);
			}

			if(!file_exists($requiredPath)){
				echo "  generating required_item_list\n";

				$itemPalette = githubFetch(
					"https://raw.githubusercontent.com/Kaooot/bedrock-network-data/master/release/$networkVersion/item_palette.json",
					$token
				);

				$itemComponentsNbt = githubFetch(
					"https://raw.githubusercontent.com/Kaooot/bedrock-network-data/master/release/$networkVersion/item_components.nbt",
					$token
				);

				file_put_contents(
					$requiredPath,
					json_encode(generateRequiredItemListFromString($itemPalette, $itemComponentsNbt), JSON_PRETTY_PRINT)
				);
			}

		}else{
			echo "  no dataset available\n";
		}
	}

	echo "  done\n\n";
}

echo "Finished\n";
echo "Output: $outDir\n";

function githubFetch(string $url, ?string $token) : string{
	$headers = ["User-Agent: LittleBrother-Generator"];

	if($token){
		$headers[] = "Authorization: Bearer $token";
	}

	$ctx = stream_context_create([
		"http" => [
			"header" => implode("\r\n", $headers),
			"timeout" => 30
		]
	]);

	$data = file_get_contents($url, false, $ctx);

	if($data === false){
		throw new RuntimeException("Failed to fetch $url");
	}

	return $data;
}

/**
 * Same as githubFetch(), but a missing file (404) gives null.
 */
function githubFetchOptional(string $url, ?string $token) : ?string{
	$headers = ["User-Agent: LittleBrother-Generator"];

	if($token){
		$headers[] = "Authorization: Bearer $token";
	}

	$ctx = stream_context_create([
		"http" => [
			"header" => implode("\r\n", $headers),
			"timeout" => 30
		]
	]);

	$data = @file_get_contents($url, false, $ctx);

	if($data === false){
		if(isset($http_response_header[0]) && str_contains($http_response_header[0], " 404")){
			return null;
		}
		throw new RuntimeException("Failed to fetch $url");
	}

	return $data;
}

/**
 * Ported from Azvyl's block_palette.nbt -> canonical_block_states.nbt converter
 * @see https://gist.github.com/Azvyl/942e8cf8534d3e48ea990aa4503b59f1
 */
function convertPaletteToCanonical(string $paletteData) : string{
	$decompressed = ErrorToExceptionHandler::trapAndRemoveFalse(fn() => zlib_decode($paletteData));

	$compoundTag = (new BigEndianNbtSerializer())->read($decompressed)->mustGetCompoundTag();

	$block_states = [];

	/** @var CompoundTag $block */
	foreach($compoundTag->getListTag("blocks") as $block){
		$block->removeTag("name_hash", "network_id", "block_id");

		$block_states[] = new TreeRoot(
			BlockStateData::fromNbt($block)->toVanillaNbt()
		);
	}

	return (new NetworkNbtSerializer())->writeMultiple($block_states);
}

function generateMetaPaletteData(int $protocol, string $dir, string $bedrockBranch, ?string $pocketMineTag, ?string $token) : void{
	$bedrockData = "https://raw.githubusercontent.com/axolotl-pm/BedrockData";
	$pocketMine = "https://raw.githubusercontent.com/pmmp/PocketMine-MP";

	if(!file_exists("$dir/canonical_block_states.nbt")){
		$palette = [];
		if($protocol < 282){
			echo "  converting runtimeid_table of PocketMine-MP $pocketMineTag\n";
			$palette = generateBuiltInPalette($dir, $protocol, fetchJson("$pocketMine/$pocketMineTag/src/pocketmine/resources/runtimeid_table.json", $token));
		}elseif($pocketMineTag !== null){
			echo "  converting runtimeid_table of PocketMine-MP $pocketMineTag\n";
			foreach(fetchJson("$pocketMine/$pocketMineTag/src/pocketmine/resources/runtimeid_table.json", $token) as $entry){
				$palette[$entry["name"]][] = $entry["data"];
			}
			$palette = sortPalette($palette);
		}else{
			echo "  converting required_block_states\n";
			foreach(fetchJson("$bedrockData/$bedrockBranch/required_block_states.json", $token) as $prefix => $blocks){
				foreach($blocks as $name => $metas){
					$palette["$prefix:$name"] = $metas;
				}
			}
			$palette = sortPalette($palette);
		}
		[$states, $metas] = convertMetaPaletteToCanonical($palette);
		file_put_contents("$dir/canonical_block_states.nbt", $states);
		file_put_contents("$dir/block_state_meta_map.json", json_encode($metas, JSON_THROW_ON_ERROR));
	}

	$blockIds = githubFetchOptional("$bedrockData/$bedrockBranch/block_id_map.json", $token);
	if(!file_exists("$dir/block_id_map.json")){
		echo "  fetching block_id_map\n";
		file_put_contents("$dir/block_id_map.json", $blockIds ?? githubFetch("$bedrockData/bedrock-1.11.0/block_id_map.json", $token));
	}

	if(!file_exists("$dir/required_item_list.json")){
		echo "  generating required_item_list\n";
		//1.2 has no BedrockData of its own
		$resources = $protocol < 261 ? "$pocketMine/$pocketMineTag/src/pocketmine/resources" : "$bedrockData/$bedrockBranch";
		$creativeItems = fetchJson("$resources/creativeitems.json", $token);
		$ids = fetchJson("$bedrockData/bedrock-1.12.0/item_id_map.json", $token);
		if($bedrockBranch !== "bedrock-1.12.0"){
			$blocks = [];
			foreach((new NetworkNbtSerializer())->readMultiple(file_get_contents("$dir/canonical_block_states.nbt")) as $root){
				$blocks[$root->mustGetCompoundTag()->getString("name")] = true;
			}
			$known = array_fill_keys(array_filter(HIDDEN_ITEMS, fn(int $id) => $protocol >= 261 || $id < 444), true);
			array_walk_recursive($creativeItems, function(mixed $value, string|int $key) use (&$known) : void{
				if($key === "id"){
					$known[$value] = true;
				}
			});
			$recipes = fetchJson("$resources/recipes.json", $token);
			array_walk_recursive($recipes, function(mixed $value, string|int $key) use (&$known) : void{
				if($key === "id" && is_int($value)){
					$known[$value] = true;
				}
			});
			$blockIds = array_flip(json_decode(file_get_contents("$dir/block_id_map.json"), true, flags: JSON_THROW_ON_ERROR));
			$ids = array_filter($ids, fn(int $id, string $name) => match(true){
				$protocol >= 282 || $id > 255 => isset($known[$id]) || ($id < 256 && isset($blocks[$name])),
				$id >= 0 => isset($blockIds[$id]),
				default => $protocol >= 261 && isset($blockIds[255 - $id]) //1.2 has no items for later blocks
			}, ARRAY_FILTER_USE_BOTH);
			$ids = array_diff($ids, getLaterIds($protocol));
		}
		file_put_contents("$dir/required_item_list.json", encodeFixedItemList($ids, $creativeItems));
	}

	if(!file_exists("$dir/biome_definitions.nbt")){
		echo "  extracting biome_definitions\n"; //the same from 1.10 to 1.12, the older versions of PocketMine-MP have none
		$source = githubFetch("$pocketMine/3.9.0/src/pocketmine/network/mcpe/protocol/BiomeDefinitionListPacket.php", $token);
		if(preg_match('/HARDCODED_NBT_BLOB = "([^"]+)"/', $source, $matches) !== 1){
			throw new RuntimeException("No biome definitions found");
		}
		file_put_contents("$dir/biome_definitions.nbt", base64_decode($matches[1], true));
	}
}

/**
 * @return list<int>
 */
function getLaterIds(int $protocol) : array{
	return array_merge(...array_values(array_filter(LATER_IDS, fn(int $firstProtocol) => $protocol < $firstProtocol, ARRAY_FILTER_USE_KEY)));
}

/**
 * @param array<string, list<int>> $palette
 * @return list<array{string, int}>
 */
function sortPalette(array $palette) : array{
	$result = [];
	foreach($palette as $name => $metas){
		sort($metas);
		foreach($metas as $meta){
			$result[] = [$name, $meta];
		}
	}
	return $result;
}

/**
 * @param list<array{name: string, data: int, id: int, runtimeID: int}> $table
 * @return list<array{string, int}>
 */
function generateBuiltInPalette(string $dir, int $protocol, array $table) : array{
	if($protocol < 223){ //no runtime IDs
		$laterIds = getLaterIds($protocol);
		$table = array_values(array_filter($table, fn(array $entry) => $entry["id"] < 256 && !in_array($entry["id"], $laterIds, true)));
		$table = array_map(fn(array $entry, int $id) => ["runtimeID" => $id] + $entry, $table, array_keys($table));
	}
	file_put_contents("$dir/block_id_map.json", json_encode(array_column($table, "id", "name"), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

	$blocks = array_column($table, null, "runtimeID");
	$palette = [];
	//these clients do not get a palette, the position of a block has to be its runtime ID
	for($id = 0, $last = max(array_keys($blocks)); $id <= $last; $id++){
		$palette[] = isset($blocks[$id]) ? [$blocks[$id]["name"], $blocks[$id]["data"]] : ["minecraft:air", 0];
	}
	return $palette;
}

/**
 * @param list<array{string, int}> $palette
 * @return array{string, list<int>}
 */
function convertMetaPaletteToCanonical(array $palette) : array{
	$reader = new ByteBufferReader(file_get_contents(__DIR__ . "/../vendor/axolotl-pm/bedrock-block-upgrade-schema/id_meta_to_nbt/1.12.0.bin"));
	$serializer = new LittleEndianNbtSerializer();
	$states = [];
	for($i = VarInt::readUnsignedInt($reader); $i > 0; $i--){
		$name = $reader->readByteArray(VarInt::readUnsignedInt($reader));
		for($j = VarInt::readUnsignedInt($reader); $j > 0; $j--){
			$meta = VarInt::readUnsignedInt($reader);
			$offset = $reader->getOffset();
			$states[$name][$meta] = $serializer->read($reader->getData(), $offset);
			$reader->setOffset($offset);
		}
	}

	$roots = [];
	$metaMap = [];
	foreach($palette as [$name, $meta]){
		$roots[] = $states[$name][$meta] ?? $states[$name][0] ?? new TreeRoot((new BlockStateData($name, [], 0))->toVanillaNbt());
		$metaMap[] = $meta;
	}
	return [(new NetworkNbtSerializer())->writeMultiple($roots), $metaMap];
}

/**
 * @param array<string, int>              $ids
 * @param list<array{id: int, damage?: int}> $creativeItems
 */
function encodeFixedItemList(array $ids, array $creativeItems) : string{
	$metas = [];
	foreach($creativeItems as $item){
		$metas[$item["id"]][$item["damage"] ?? 0] = true;
	}

	$result = [];
	foreach($ids as $name => $id){
		$result[$name] = ["runtime_id" => $id, "component_based" => false];
		if(count($metas[$id] ?? []) > 1){
			$result[$name]["metas"] = array_keys($metas[$id]);
		}
	}
	return json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

/**
 * @return mixed[]
 */
function fetchJson(string $url, ?string $token) : array{
	return json_decode(githubFetch($url, $token), true, flags: JSON_THROW_ON_ERROR);
}

function convertRequiredStatesToCanonical(string $requiredStates) : string{
	$serializer = new NetworkNbtSerializer();
	$roots = [];

	/** @var CompoundTag $entry */
	foreach($serializer->read($requiredStates)->getTag()->getValue() as $entry){
		$roots[] = new TreeRoot($entry->getCompoundTag("block"));
	}

	return $serializer->writeMultiple($roots);
}

/**
 * @return array<string, int>
 */
function generateBiomeIdMap(string $definitionsPath, string $oldestIdMap) : array{
	$definitions = (new NetworkNbtSerializer())->read(file_get_contents($definitionsPath))->mustGetCompoundTag();
	$ids = json_decode($oldestIdMap, true, flags: JSON_THROW_ON_ERROR);

	return array_intersect_key($ids, $definitions->getValue());
}

function generateMetaMap(string $nbtPath) : array {
	$serializer = new NetworkNbtSerializer();
	$trees = $serializer->readMultiple(file_get_contents($nbtPath));

	$meta = [];
	$lastBlockName = null;
	$currentMeta = -1;

	foreach($trees as $tree){
		$tag = $tree->mustGetCompoundTag();
		$blockName = $tag->getString("name");

		if($blockName !== $lastBlockName){
			$currentMeta = 0;
			$lastBlockName = $blockName;
		}else{
			$currentMeta++;
		}

		$meta[] = $currentMeta;
	}

	return $meta;
}

/**
 * @param string $json              String JSON from item_palette.json
 * @param string $itemComponentsNbt Binary NBT data from item_components.nbt
 * @return array
 */
function generateRequiredItemListFromString(string $json, string $itemComponentsNbt) : array{
	$data = json_decode($json, true);

	if(!isset($data["items"])){
		return [];
	}

	$decompressed = ErrorToExceptionHandler::trapAndRemoveFalse(fn() => zlib_decode($itemComponentsNbt));

	$serializer = new BigEndianNbtSerializer();
	$root = $serializer->read($decompressed)->mustGetCompoundTag();
	$emptyNBT = new CompoundTag();
	$componentMap = [];
	foreach($root->getValue() as $itemName => $componentsTag){
		if(!$emptyNBT->equals($componentsTag)){
			/** @var CompoundTag $componentsTag */
			$componentNBT = CompoundTag::create()->setTag("components", $componentsTag->getCompoundTag("components"));
			$componentMap[$itemName] = base64_encode((new LittleEndianNbtSerializer())->write(new TreeRoot($componentNBT)));
		}
	}

	$items = $data["items"];
	usort($items, fn($a, $b) => strcmp($a["name"], $b["name"]));

	$result = [];

	foreach($items as $item){
		$name = $item["name"];
		$hasComponent = $item["component_based"] ?? false;

		$result[$name] = [
			"runtime_id" => $item["id"] ?? 0,
			"component_based" => $hasComponent,
			"version" => $item["version"] ?? 2
		];

		if(isset($componentMap[$name])){
			$result[$name]["component_nbt"] = $componentMap[$name];
		}
	}

	return $result;
}
