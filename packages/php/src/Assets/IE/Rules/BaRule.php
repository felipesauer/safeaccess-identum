<?php

declare(strict_types=1);

namespace SafeAccess\Identum\Assets\IE\Rules;

use SafeAccess\Identum\Assets\IE\AbstractStateRule;

/**
 * Validates Bahia (BA) IE numbers.
 *
 * Accepts 8 or 9 digit formats, with two check digits. DV2 (the last digit) is computed
 * first, over the body; DV1 (second to last) is then computed over body + DV2, with weights
 * descending to 2.
 *
 * The digit that picks the module is the first one for an 8-digit IE and the second one
 * for a 9-digit IE:
 *  - 6, 7 or 9: Mod-11 (rest < 2 gives DV = 0)
 *  - anything else: Mod-10 over the weighted sum (rest 0 gives DV = 0)
 *
 * Source: SINTEGRA, roteiro de crítica da IE da Bahia.
 */
final class BaRule extends AbstractStateRule
{
    public function execute(string $ie): bool
    {
        $digits = $this->digits($ie);
        $len = strlen($digits);

        if ($digits === '' || ($len !== 8 && $len !== 9) || $this->allSameDigits($digits)) {
            return false;
        }

        $bodyLen = $len - 2;
        $body = substr($digits, 0, $bodyLen);
        $useMod11 = in_array((int) $digits[$len - 8], [6, 7, 9], true);

        // DV2
        $dv2 = $this->dv($this->toIntArray($body), $this->weightsDesc($bodyLen + 1), $useMod11);

        // DV1 (with DV2 appended)
        $dv1 = $this->dv($this->toIntArray($body . $dv2), $this->weightsDesc($bodyLen + 2), $useMod11);

        return (int) $digits[$bodyLen] === $dv1 && (int) $digits[$bodyLen + 1] === $dv2;
    }

    /**
     * Returns descending weights from $from down to 2 (inclusive).
     *
     * @return array<int,int>
     */
    private function weightsDesc(int $from): array
    {
        $w = [];
        for ($i = $from; $i >= 2; $i--) {
            $w[] = $i;
        }
        return $w;
    }

    /**
     * Mod 11 (rest < 2 gives 0) or Mod 10 (rest 0 gives 0) over the weighted sum.
     *
     * @param array<int,int> $digits
     * @param array<int,int> $weights
     */
    private function dv(array $digits, array $weights, bool $useMod11): int
    {
        $sum = self::sumProducts($digits, $weights);

        if ($useMod11) {
            $rest = $sum % 11;
            return ($rest < 2) ? 0 : 11 - $rest;
        }

        return (10 - ($sum % 10)) % 10;
    }
}
