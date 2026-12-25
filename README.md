<div align="center">

<h1>
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/logo-dark.svg">
    <img src="assets/logo-light.svg" alt="LittleBrother" height="110">
  </picture>
</h1>

### Bedrock Multi-Version Compatibility Layer for PocketMine-MP

A PocketMine-MP plugin that provides a **packet translation layer** allowing players using **older Minecraft Bedrock client versions** to connect to servers running newer protocol versions — without forcing anyone to update.

[![License](https://img.shields.io/github/license/nicholass003/LittleBrother)](LICENSE)
[![PocketMine API](https://img.shields.io/badge/PocketMine--MP%20API-5.53.0-blue)](https://github.com/pmmp/PocketMine-MP)
[![GitHub Release](https://img.shields.io/github/v/release/nicholass003/LittleBrother)](https://github.com/nicholass003/LittleBrother/releases)
[![GitHub Downloads](https://img.shields.io/github/downloads/nicholass003/LittleBrother/total)](https://github.com/nicholass003/LittleBrother/releases)

[![Poggit](https://poggit.pmmp.io/shield.state/LittleBrother)](https://poggit.pmmp.io/p/LittleBrother)
[![Poggit API](https://poggit.pmmp.io/shield.api/LittleBrother)](https://poggit.pmmp.io/p/LittleBrother)
[![Poggit Downloads](https://poggit.pmmp.io/shield.dl.total/LittleBrother)](https://poggit.pmmp.io/p/LittleBrother)

[![Discord](https://img.shields.io/discord/1230982180742631457?logo=discord&logoColor=white&color=5865F2)](https://discord.gg/EEJK2vxtCp)
[![GitHub Stars](https://img.shields.io/github/stars/nicholass003/LittleBrother)](https://github.com/nicholass003/LittleBrother/stargazers)

</div>

---

## ⚠️ Project Status

> **🚧 Active Alpha Development**
>
> LittleBrother is currently in active development and the core translation system is evolving rapidly.
>
> While many packet translators and runtime mappings are already implemented and functioning correctly, protocol translation support is still considered experimental and may vary depending on the protocol version, gameplay feature, or packet type.
>
> Stability and compatibility continue to improve between releases, but issues such as desync, incomplete packet handling, or runtime mapping inconsistencies may still occur.

---

## 🎯 Why LittleBrother?

One of the most frustrating problems in Minecraft Bedrock server hosting:

> **Players using older clients can't join servers running newer protocol versions.**

Instead of forcing players to update — or downgrading your server — LittleBrother introduces a **seamless translation layer** that bridges the gap between protocol versions automatically.

✅ No forced client updates  
✅ No server downgrades  
✅ Transparent to players  
✅ Clean, modular architecture

---

## 🧠 How It Works

LittleBrother sits silently between the client and the server, translating packets in both directions in real time using the new **Axiom runtime translation architecture**.

```text
Client (Old Protocol)
        │
        ▼
┌───────────────────┐
│  Runtime Inbound  │  ← Translates old → new
│    Translator     │
└───────────────────┘
        │
        ▼
PocketMine Server (Latest Protocol)
        │
        ▼
┌───────────────────┐
│ Runtime Outbound  │  ← Translates new → old
│    Translator     │
└───────────────────┘
        │
        ▼
Client (Old Protocol)
```

> Old clients send packets → LittleBrother translates them at runtime → Server processes normally → Responses are translated back into compatible packets. ✨

---

## 🕹️ Legacy Clients (0.14)

LittleBrother can also let the **Minecraft: Bedrock Edition 0.14** client join a modern server. These clients use a different wire format, so they connect through a separate transport on their own port (default `19134`).

```yaml
legacy:
  enabled: true
  allowed-names: [Steve]
```

> ⚠️ 0.14 clients cannot be authenticated. The transport is off by default, only the listed names can join (as `L_<name>`), and they are never operators. Do not expose the port to the internet.

See [`docs/protocol-support.md`](docs/protocol-support.md) for what is supported.

---

## 🔑 Clients below 1.20.0

These clients send no login that Xbox Live has verified, so a server with `xbox-auth=on` refuses them. Let the players sign in with a Microsoft code instead:

```yaml
xbox-code:
  enabled: true
  client-id: ""
```

See [`docs/xbox-code-login.md`](docs/xbox-code-login.md) for the setup and what the server receives.

---

## 🏗️ Architecture Overview

LittleBrother is built around a modular runtime translation architecture designed to scale across multiple Bedrock protocol versions.

| Component                      | Description                                                                 |
| ------------------------------ | --------------------------------------------------------------------------- |
| 🔄 **Runtime Translator**      | Core runtime engine handling packet translation between protocol versions   |
| ⚡ **Axiom Runtime Codecs**     | Dynamic protocol-aware serialization and deserialization system             |
| 🛠️ **Manual Packet Handlers** | Handles complex packets where automatic runtime translation is insufficient |
| 🗺️ **Runtime Mapping System** | Handles block, item, and runtime ID remapping across versions               |

---

## 🛠️ Development Tools

LittleBrother ships with internal tools that assist protocol research, runtime mapping, and development workflows.

---

### 📥 `generate-protocol-data.php`

Downloads the required Bedrock protocol data from **axolotl-pm/BedrockData**.

**Fetched data includes:**

* `canonical_block_states.nbt`
* `block_state_meta_map.json`
* `required_item_list.json`
* `biome_id_map.json` (protocols before 844) and `biome_definitions.nbt` (protocols up to 786)
* `data_driven_blocks.nbt` (since protocol 2193 / 1.26.50, versions without it are skipped)

Stored per protocol version inside:

```text
resources/data/bedrock/<protocol>/
```

**Usage:**

```bash
php tools/generate-protocol-data.php --config=config/bedrock-data.json
```

The script automatically fetches data from GitHub, caches results locally, and skips already-downloaded versions. ⚡

---

## 📦 Planned Features

* [x] 🌐 Multi-version Bedrock client compatibility
* [x] ⚡ Runtime-based packet translation
* [x] 🛠️ Manual packet handlers for complex packets
* [x] 🗺️ Runtime ID remapping system
* [x] 🔄 Bidirectional protocol translation
* [x] 🕹️ Experimental 0.14 client support
* [x] 🌍 Broader legacy protocol support (0.15.0 to 1.27.0 preview)
* [ ] ⚙️ Improved gameplay synchronization across versions

---

## 📌 Important Notes

LittleBrother is a **full runtime packet translation system**, not just a handshake modifier.

The plugin handles:

* Packet structure differences across versions
* Runtime ID remapping
* Protocol-level serialization changes
* Dynamic packet translation between supported protocols

> ⚠️ Very large version gaps may still require additional manual handling and runtime adjustments.

---

## 💖 Support Development

If you find LittleBrother or my other PocketMine-MP plugins useful, your support means a lot! It helps me dedicate more time and resources to improving and expanding these tools for the community. 💙

### 💰 Financial Support

Donations are welcome via **[PayPal](https://paypal.me/FireRashkar)**. Your generosity helps cover hosting, development tools, and everything that keeps this project alive.

### 💻 Code Contributions

Pull requests are always welcome! If you're a developer who wants to help build the future of multi-version Bedrock compatibility, jump in.

### 📝 Feedback & Bug Reports

Your feedback shapes the direction of this project. Found a bug? Have a feature idea? [Open an issue](https://github.com/nicholass003/LittleBrother/issues) — every bit of feedback helps.

---

### 🙏 Acknowledgements

A heartfelt thank you to everyone who has supported this project — through code contributions, donations, or valuable feedback. You keep this project alive and thriving. 🚀

---

## 👤 Author

- [@nicholass003](https://github.com/nicholass003/)

---

<div align="center">

Made with ❤️ for the PocketMine-MP community

</div>