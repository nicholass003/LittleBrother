# Sign in with a code (clients below 1.20.0)

Clients below 1.20.0 do not send a login that Xbox Live has verified. They only claim a name, so a server with `xbox-auth=on` can not know who is joining. With this feature the player proves it through Microsoft instead. Clients from 1.20.0 on join as usual and never see a code.

## Setup

In `plugin_data/LittleBrother/config.yml`:

```yaml
xbox-code:
  enabled: true
  client-id: ""
```

Restart the server and keep `xbox-auth=on` in `server.properties` and `verify-xuid: true` in `pocketmine.yml`. An existing config does not get the new section by itself, add it by hand.

### Which client id

| `client-id` | Microsoft shows the player | Use it for |
|---|---|---|
| empty | *Minecraft* | private servers and tests. It is the id of the Minecraft app. Microsoft does not offer it for servers and may stop it. |
| your own | the name of your application | public servers |

For your own id, register an application in the [Microsoft Entra admin center](https://entra.microsoft.com) that accepts personal Microsoft accounts, allow *public client flows* under *Authentication*, and copy the *Application (client) ID*. It needs no secret and no redirect URI.

## For players

1. Join the server. The screen shows an address and a code.
2. Open the address on any device, enter the code and sign in with **the account that the game uses**.
3. Join the server again.

The server then remembers the game for 12 hours, or until it restarts.

**Only enter a code that your own game shows you**, on a server that you trust. Never enter a code that someone sends you, you would let them join with your account.

### Changing the account

Change it in the game and join again, a new code appears. The browser is often still signed in with the old account, so choose the right one there or use a private window. The server remembers one account per game, so changing back asks for a code again.

### Messages

| Message | Meaning |
|---|---|
| You signed in as A, but the game uses B | The code was approved with another account. Join again for a new code. |
| The code is no longer valid | It was declined or is too old. Join again for a new one. |
| Too many players are signing in | At most 5 codes per IP address and 100 in total can be open. Wait a few minutes. |
| Xbox Live could not be reached | The server has no connection to Microsoft, its log tells more. |

## How it works

1. The server asks Microsoft for a code. It gets one for the player and a secret one that belongs to it.
2. The player approves the code on the website of Microsoft.
3. When the player joins again, the server exchanges its secret code for a token and asks Xbox Live whose token it is.
4. Xbox Live answers with the gamertag and the XUID. Both have to match the ones of the game.

The name comes from Xbox Live over a verified connection, so the client can not forge it. The result belongs to the encryption key of the game: someone else who claims the same name gets a code of their own.

## What the server receives

| Data | What happens to it |
|---|---|
| Gamertag and XUID | kept in memory for up to 12 hours, and in the player data as for every other player |
| Token | used once to read the two above, then dropped. It is neither saved nor logged. |
| Password | never reaches the server |
| E-mail address | not requested |

The token itself would allow more than reading the name, because it is an Xbox Live login of the player. LittleBrother does not use it for anything else.

## Limits

* 0.15 to 1.1 (protocol 81 to 113) have no encryption. The server also ties them to the IP address, but someone who can read the connection could still repeat a login.
* Do not switch `xbox-auth` off for a while instead of using this. PocketMine-MP then saves an empty XUID, and with `verify-xuid: true` the same account is refused when it joins verified later.
