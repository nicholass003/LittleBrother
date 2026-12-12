<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Common;

final class Color{

	public static function fromARGB(int $argb) : self{
		return new self(
			a: ($argb >> 24) & 0xFF,
			r: ($argb >> 16) & 0xFF,
			g: ($argb >> 8) & 0xFF,
			b: $argb & 0xFF
		);
	}

	/**
	 * The original string is retained in {@see $source}; text that is not a 1-8 digit hex number has the value 0.
	 */
	public static function fromHex(string $hex) : self{
		$digits = ltrim($hex, '#');
		if(strlen($digits) === 6){
			$digits = 'FF' . $digits;
		}
		$argb = preg_match('/^[0-9a-fA-F]{1,8}$/', $digits) === 1 ? (int) hexdec($digits) : 0;
		$color = self::fromARGB($argb);
		return new self($color->a, $color->r, $color->g, $color->b, $hex);
	}

	public function __construct(
		public readonly int $a,
		public readonly int $r,
		public readonly int $g,
		public readonly int $b,
		public readonly ?string $source = null
	){}

	public function toARGB() : int{
		return ($this->a << 24) | ($this->r << 16) | ($this->g << 8) | $this->b;
	}

	public function toHex() : string{
		return strtoupper(sprintf('%02X%02X%02X%02X', $this->a, $this->r, $this->g, $this->b));
	}

	/**
	 * Text form used by string-encoded skin colours: the original string when there is one, otherwise #aarrggbb.
	 */
	public function toSkinString() : string{
		return $this->source ?? '#' . strtolower($this->toHex());
	}

	public function __toString() : string{
		return $this->toHex();
	}
}