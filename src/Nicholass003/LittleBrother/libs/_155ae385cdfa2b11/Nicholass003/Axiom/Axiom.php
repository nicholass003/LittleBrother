<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol100;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol1001;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol101;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol102;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol105;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol106;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol107;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol113;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol137;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol141;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol150;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol160;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol201;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2168;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2169;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2193;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2225;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol223;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2259;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol2272;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol261;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol274;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol282;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol291;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol313;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol332;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol340;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol354;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol361;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol388;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol389;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol390;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol407;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol408;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol41;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol419;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol422;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol428;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol431;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol440;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol448;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol45;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol465;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol471;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol475;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol486;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol503;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol527;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol534;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol544;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol545;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol554;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol557;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol560;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol567;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol568;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol575;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol582;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol589;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol594;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol618;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol622;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol630;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol649;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol662;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol671;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol685;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol686;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol712;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol729;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol748;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol766;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol776;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol786;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol800;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol81;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol818;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol819;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol82;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol827;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol83;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol84;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol844;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol859;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol860;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol898;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol91;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol92;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol924;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol944;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol\Protocol975;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Axiom{

    /** @var array<string, CodecBuilder> */
    private static array $cache = [];

    public static function for(int $protocol, ?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        $version = ProtocolVersion::tryFrom($protocol) ?? throw new \InvalidArgumentException("Unsupported protocol: $protocol");

        $key = $protocol . "|" . ($mc?->__toString() ?? "*");

        if(isset(self::$cache[$key])){
            return self::$cache[$key];
        }

        $builder = match($version){
            ProtocolVersion::v41 => Protocol41::build($mc),
            ProtocolVersion::v45 => Protocol45::build($mc),
            ProtocolVersion::v81 => Protocol81::build($mc),
            ProtocolVersion::v82 => Protocol82::build($mc),
            ProtocolVersion::v83 => Protocol83::build($mc),
            ProtocolVersion::v84 => Protocol84::build($mc),
            ProtocolVersion::v91 => Protocol91::build($mc),
            ProtocolVersion::v92 => Protocol92::build($mc),
            ProtocolVersion::v100 => Protocol100::build($mc),
            ProtocolVersion::v101 => Protocol101::build($mc),
            ProtocolVersion::v102 => Protocol102::build($mc),
            ProtocolVersion::v105 => Protocol105::build($mc),
            ProtocolVersion::v106 => Protocol106::build($mc),
            ProtocolVersion::v107 => Protocol107::build($mc),
            ProtocolVersion::v113 => Protocol113::build($mc),
            ProtocolVersion::v137 => Protocol137::build($mc),
            ProtocolVersion::v141 => Protocol141::build($mc),
            ProtocolVersion::v150 => Protocol150::build($mc),
            ProtocolVersion::v160 => Protocol160::build($mc),
            ProtocolVersion::v201 => Protocol201::build($mc),
            ProtocolVersion::v223 => Protocol223::build($mc),
            ProtocolVersion::v261 => Protocol261::build($mc),
            ProtocolVersion::v274 => Protocol274::build($mc),
            ProtocolVersion::v282 => Protocol282::build($mc),
            ProtocolVersion::v291 => Protocol291::build($mc),
            ProtocolVersion::v313 => Protocol313::build($mc),
            ProtocolVersion::v332 => Protocol332::build($mc),
            ProtocolVersion::v340 => Protocol340::build($mc),
            ProtocolVersion::v354 => Protocol354::build($mc),
            ProtocolVersion::v361 => Protocol361::build($mc),
            ProtocolVersion::v388 => Protocol388::build($mc),
            ProtocolVersion::v389 => Protocol389::build($mc),
            ProtocolVersion::v390 => Protocol390::build($mc),
            ProtocolVersion::v407 => Protocol407::build($mc),
            ProtocolVersion::v408 => Protocol408::build($mc),
            ProtocolVersion::v419 => Protocol419::build($mc),
            ProtocolVersion::v422 => Protocol422::build($mc),
            ProtocolVersion::v428 => Protocol428::build($mc),
            ProtocolVersion::v431 => Protocol431::build($mc),
            ProtocolVersion::v440 => Protocol440::build($mc),
            ProtocolVersion::v448 => Protocol448::build($mc),
            ProtocolVersion::v465 => Protocol465::build($mc),
            ProtocolVersion::v471 => Protocol471::build($mc),
            ProtocolVersion::v475 => Protocol475::build($mc),
            ProtocolVersion::v486 => Protocol486::build($mc),
            ProtocolVersion::v503 => Protocol503::build($mc),
            ProtocolVersion::v527 => Protocol527::build($mc),
            ProtocolVersion::v534 => Protocol534::build($mc),
            ProtocolVersion::v544 => Protocol544::build($mc),
            ProtocolVersion::v545 => Protocol545::build($mc),
            ProtocolVersion::v554 => Protocol554::build($mc),
            ProtocolVersion::v557 => Protocol557::build($mc),
            ProtocolVersion::v560 => Protocol560::build($mc),
            ProtocolVersion::v567 => Protocol567::build($mc),
            ProtocolVersion::v568 => Protocol568::build($mc),
            ProtocolVersion::v575 => Protocol575::build($mc),
            ProtocolVersion::v582 => Protocol582::build($mc),
            ProtocolVersion::v589 => Protocol589::build($mc),
            ProtocolVersion::v594 => Protocol594::build($mc),
            ProtocolVersion::v618 => Protocol618::build($mc),
            ProtocolVersion::v622 => Protocol622::build($mc),
            ProtocolVersion::v630 => Protocol630::build($mc),
            ProtocolVersion::v649 => Protocol649::build($mc),
            ProtocolVersion::v662 => Protocol662::build($mc),
            ProtocolVersion::v671 => Protocol671::build($mc),
            ProtocolVersion::v685 => Protocol685::build($mc),
            ProtocolVersion::v686 => Protocol686::build($mc),
            ProtocolVersion::v712 => Protocol712::build($mc),
            ProtocolVersion::v729 => Protocol729::build($mc),
            ProtocolVersion::v748 => Protocol748::build($mc),
            ProtocolVersion::v766 => Protocol766::build($mc),
            ProtocolVersion::v776 => Protocol776::build($mc),
            ProtocolVersion::v786 => Protocol786::build($mc),
            ProtocolVersion::v800 => Protocol800::build($mc),
            ProtocolVersion::v818 => Protocol818::build($mc),
            ProtocolVersion::v819 => Protocol819::build($mc),
            ProtocolVersion::v827 => Protocol827::build($mc),
            ProtocolVersion::v844 => Protocol844::build($mc),
            ProtocolVersion::v859 => Protocol859::build($mc),
            ProtocolVersion::v860 => Protocol860::build($mc),
            ProtocolVersion::v898 => Protocol898::build($mc),
            ProtocolVersion::v924 => Protocol924::build($mc),
            ProtocolVersion::v944 => Protocol944::build($mc),
            ProtocolVersion::v975 => Protocol975::build($mc),
            ProtocolVersion::v1001 => Protocol1001::build($mc),
            ProtocolVersion::v2168 => Protocol2168::build($mc),
            ProtocolVersion::v2169 => Protocol2169::build($mc),
            ProtocolVersion::v2193 => Protocol2193::build($mc),
            ProtocolVersion::v2225 => Protocol2225::build($mc),
            ProtocolVersion::v2259 => Protocol2259::build($mc),
            ProtocolVersion::v2272 => Protocol2272::build($mc),
            default => throw new \InvalidArgumentException("Protocol $protocol not yet implemented in Axiom"),
        };
        return self::$cache[$key] = $builder;
    }

    public static function clearCache() : void{
        self::$cache = [];
    }
}