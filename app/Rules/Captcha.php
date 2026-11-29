<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Self-hosted image captcha. The code is drawn as shapes (never as text in the page)
 * and each code can only be tried once.
 */
class Captcha implements ValidationRule
{
    private const SESSION_KEY = 'captcha';

    /** Seven-segment strokes per digit, as [x1, y1, x2, y2] on a 20x36 cell. */
    private const SEGMENTS = [
        'a' => [0, 0, 20, 0], 'b' => [20, 0, 20, 18], 'c' => [20, 18, 20, 36], 'd' => [0, 36, 20, 36],
        'e' => [0, 18, 0, 36], 'f' => [0, 0, 0, 18], 'g' => [0, 18, 20, 18],
    ];

    private const DIGITS = ['abcdef', 'bc', 'abged', 'abgcd', 'fgbc', 'afgcd', 'afgedc', 'abc', 'abcdefg', 'abcfgd'];

    /** Creates a new code, remembers it in the session and returns it drawn as an SVG. */
    public static function image(): string
    {
        $code = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        session([self::SESSION_KEY => $code]);

        $jitter = fn (int $value): int => $value + random_int(-2, 2);
        $shapes = '';

        foreach (str_split($code) as $index => $digit) {
            $path = '';
            foreach (str_split(self::DIGITS[(int) $digit]) as $segment) {
                [$x1, $y1, $x2, $y2] = self::SEGMENTS[$segment];
                $path .= sprintf('M%d %dL%d %d', $jitter($x1), $jitter($y1), $jitter($x2), $jitter($y2));
            }
            $shapes .= sprintf(
                '<path transform="translate(%d %d) rotate(%d 10 18)" d="%s" fill="none" stroke="#14201a" stroke-width="4" stroke-linecap="round"/>',
                18 + $index * 36, random_int(8, 16), random_int(-14, 14), $path
            );
        }

        for ($i = 0; $i < 45; $i++) {
            $shapes .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="#9c7a32" opacity=".55"/>', random_int(0, 200), random_int(0, 60), random_int(1, 3));
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" width="200" height="60" role="img" aria-label="Security code">'
            .'<rect width="200" height="60" rx="8" fill="#ece4d2"/>'.$shapes.'</svg>';
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $expected = session()->pull(self::SESSION_KEY);

        if (! is_string($expected) || ! hash_equals($expected, trim((string) $value))) {
            $fail('The security code did not match. Please try the new one.');
        }
    }
}
