# Protocol Support

This document describes the Minecraft Bedrock protocol versions currently supported by **LittleBrother**.

LittleBrother provides a runtime-based protocol translation layer that allows clients using different Bedrock protocol versions to connect to servers running the native PocketMine-MP protocol.

> [!WARNING]
> Protocol translation support is **experimental**. The runtime translation system is still under active development and compatibility may vary between releases.

---

## Current Server Protocol

| Protocol | Minecraft Version | Notes                         |
| -------- | ----------------- | ----------------------------- |
| 2259     | 1.26.70           | Native PocketMine-MP protocol |

The native protocol corresponds to the version used by the running PocketMine-MP server.

---

## Experimental Translation Support

| Protocol | Minecraft Version | Status                   |
| -------- | ----------------- | ------------------------ |
| 2272     | 1.27.0 (preview)  | Experimental             |
| 2225     | 1.26.60           | Supported                |
| 2193     | 1.26.50           | Supported                |
| 2169     | 1.26.45           | Supported                |
| 2168     | 1.26.40           | Supported                |
| 1001     | 1.26.30           | Supported                |
| 975      | 1.26.20           | Supported                |
| 944      | 1.26.10           | Supported                |
| 924      | 1.26.0            | Supported                |
| 898      | 1.21.130          | Supported                |
| 860      | 1.21.124          | Supported                |
| 859      | 1.21.120          | Supported                |
| 844      | 1.21.110          | Supported                |
| 827      | 1.21.100          | Experimental             |
| 819      | 1.21.93           | Experimental             |
| 818      | 1.21.90           | Experimental             |
| 800      | 1.21.80           | Experimental             |
| 786      | 1.21.70           | Experimental             |
| 776      | 1.21.60           | Experimental             |
| 766      | 1.21.50           | Experimental             |
| 748      | 1.21.40           | Experimental             |
| 729      | 1.21.30           | Experimental             |
| 712      | 1.21.20           | Experimental             |
| 686      | 1.21.2            | Experimental             |
| 685      | 1.21.0            | Experimental             |
| 671      | 1.20.80           | Experimental             |
| 662      | 1.20.70           | Experimental             |
| 649      | 1.20.60           | Experimental             |
| 630      | 1.20.50           | Experimental             |
| 622      | 1.20.40           | Experimental             |
| 618      | 1.20.30           | Experimental             |
| 594      | 1.20.10           | Experimental             |
| 589      | 1.20.0            | Experimental             |
| 582      | 1.19.80           | Experimental             |
| 575      | 1.19.70           | Experimental             |
| 568      | 1.19.63           | Experimental             |
| 567      | 1.19.60           | Experimental             |
| 560      | 1.19.50           | Experimental             |
| 557      | 1.19.40           | Experimental             |
| 554      | 1.19.30           | Experimental             |
| 545      | 1.19.21           | Experimental             |
| 544      | 1.19.20           | Experimental             |
| 534      | 1.19.10           | Experimental             |
| 527      | 1.19.0            | Experimental             |
| 503      | 1.18.30           | Experimental             |
| 486      | 1.18.10           | Experimental             |
| 475      | 1.18.0            | Experimental             |
| 471      | 1.17.40           | Experimental             |
| 465      | 1.17.30           | Experimental             |
| 448      | 1.17.10           | Experimental             |
| 440      | 1.17.0            | Experimental             |
| 431      | 1.16.220          | Experimental             |
| 428      | 1.16.210          | Experimental             |
| 422      | 1.16.200          | Experimental             |
| 419      | 1.16.100          | Experimental             |
| 408      | 1.16.20           | Experimental             |
| 407      | 1.16.0            | Experimental             |
| 390      | 1.14.60           | Experimental             |
| 389      | 1.14.0            | Experimental             |
| 388      | 1.13.0            | Experimental             |
| 361      | 1.12.0            | Experimental             |
| 354      | 1.11.0            | Experimental             |
| 340      | 1.10.0            | Experimental             |
| 332      | 1.9.0             | Experimental             |
| 313      | 1.8.0             | Experimental             |
| 291      | 1.7.0             | Experimental             |
| 282      | 1.6.0             | Experimental             |
| 274      | 1.5.0             | Experimental             |
| 261      | 1.4.0             | Experimental             |
| 223      | 1.2.13            | Experimental             |
| 201      | 1.2.10            | Experimental             |
| 160      | 1.2.7             | Experimental             |
| 150      | 1.2.6             | Experimental             |
| 141      | 1.2.5             | Experimental             |
| 137      | 1.2.0             | Experimental             |
| 113      | 1.1.0             | Experimental             |
| 107      | 1.0.7             | Experimental             |
| 106      | 1.0.6             | Experimental             |
| 105      | 1.0.5             | Experimental             |
| 102      | 1.0.4             | Experimental             |
| 101      | 1.0.3             | Experimental             |
| 100      | 1.0.0             | Experimental             |
| 92       | 1.0.0.1           | Experimental             |
| 91       | 0.16.0            | Experimental             |
| 84       | 0.15.10           | Experimental             |
| 83       | 0.15.9            | Experimental             |
| 82       | 0.15.4            | Experimental             |
| 81       | 0.15.0            | Experimental             |

Experimental protocols may not support all packets, gameplay systems, or runtime mappings. Issues such as desync, visual glitches, missing interactions, or packet incompatibilities may still occur.

### Tried with the real game

0.15.4, 1.16.100, 1.18.30, 1.19.50, 1.20.10, 1.21.20, 1.21.93 and 1.26.70 have joined with the real game. The other versions may have more problems, reports are welcome.

### Blocks and items that are newer than the client

The client does not know them. Such a block looks like another block, and such an item shows as "update!" and cannot be moved. Nothing is lost on the server.

### Clients below 1.20.0

These versions do not send a login that Xbox Live has verified (tested with 1.16.100, 1.18.30 and 1.19.50). With `xbox-auth=on` they are refused, unless players may [sign in with a code](xbox-code-login.md).

### Clients below 1.16.100

Except for 0.15.4, these versions were tested with a simulated client only (login, chunks, chat, commands, movement, breaking and placing blocks, dropping items, crafting, chests), not with the real game yet.

* **0.15 to 1.1 (81 to 113)**: the connection is not encrypted, so the server cannot prove that the owner of a login is the one who sends it. Do not open a public server with `xbox-auth=off` for them.
* 0.15 and 0.16 only show the world up to y 127. 0.15 does not use the resource packs of the server, and only plays some of its sounds, like placing and breaking blocks.
* Flower pots and item frames may look empty for 1.2 to 1.12.

---

## Legacy Client Support

Clients of Minecraft: Bedrock Edition 0.14 speak a different wire format, so they are not translated by the runtime translators above. They join through a separate transport with its own port.

| Protocol | Minecraft Version | Status       |
| -------- | ----------------- | ------------ |
| 45       | 0.14.0.7          | Experimental |

0.14 clients cannot be authenticated. The transport is disabled by default and only the names listed in `legacy.allowed-names` can join, as `L_<name>`.

```yaml
legacy:
  enabled: true
  address: 0.0.0.0
  port: 19134
  allowed-names: [Steve]
  commands: true
```

Supported for 0.14: terrain, block changes in both directions, movement, chat, commands with the permissions of a normal player, other players, dropped items, mobs, combat and hearts, eating, inventory, chests, crafting table and furnaces.

Not supported for 0.14: projectiles, falling blocks and other entities, block entities such as signs, enchanting tables, anvils and brewing stands, sounds, particles, weather, and other dimensions.

---

## Notes

* Translation is now implemented using the **Axiom runtime codec architecture**.
* The previous schema-driven translation pipeline has been deprecated and removed.
* Packet translation is handled dynamically at runtime using protocol-aware codecs and translators.
* Some packets still require **manual translation handlers** where automatic runtime translation is insufficient.
* Runtime block and item mappings may vary between protocol versions.
* Compatibility depends heavily on gameplay features, packet structure differences, and runtime ID changes between versions.

---

## Architecture Overview

LittleBrother is currently transitioning toward a long-term multi-version infrastructure powered by the internal **Axiom** runtime system.

The new runtime architecture focuses on:

* reducing protocol-specific duplication
* improving maintainability of translators
* simplifying protocol upgrades
* supporting scalable multi-version compatibility

This architecture is still evolving and may change significantly between alpha releases.

---

## Future Support

Additional protocol versions will continue to be supported as the runtime translation system matures.

Long-term goals include:

* broader Bedrock protocol coverage
* improved runtime mapping stability
* better gameplay synchronization across versions
* reduced manual packet translation requirements

---

## Related Documentation

* Changelog:
  [`changelogs/index.md`](../changelogs/index.md)

* Project Repository:
  https://github.com/nicholass003/LittleBrother
