import { AbstractStateRule } from '../abstract-state-rule.js';

/**
 * Validates Bahia (BA) IE numbers.
 *
 * Both 8-digit and 9-digit formats are accepted, with two check digits. DV2 (the last
 * digit) is calculated first, over the body; DV1 (second to last) is then calculated over
 * body + DV2, with weights descending to 2.
 *
 * The digit that picks the module is the first one for an 8-digit IE and the second one
 * for a 9-digit IE:
 * - 6, 7 or 9: Mod-11 (rest < 2 gives DV = 0)
 * - anything else: Mod-10 over the weighted sum (rest 0 gives DV = 0)
 *
 * Source: SINTEGRA, roteiro de crítica da IE da Bahia.
 */
export class BaRule extends AbstractStateRule {
    execute(ie: string): boolean {
        const d = this.digits(ie);
        const len = d.length;
        if (d === '' || (len !== 8 && len !== 9) || this.allSameDigits(d)) return false;

        const bodyLen = len - 2;
        const body = d.slice(0, bodyLen);
        const useMod11 = [6, 7, 9].includes(Number(d[len - 8]));

        const dv2 = this.dv(this.toIntArray(body), this.weightsDesc(bodyLen + 1), useMod11);
        const dv1 = this.dv(
            this.toIntArray(body + String(dv2)),
            this.weightsDesc(bodyLen + 2),
            useMod11,
        );

        return Number(d[bodyLen]) === dv1 && Number(d[bodyLen + 1]) === dv2;
    }

    /** Weights from `from` down to 2. */
    private weightsDesc(from: number): number[] {
        const w: number[] = [];
        for (let i = from; i >= 2; i--) w.push(i);
        return w;
    }

    private dv(digits: number[], weights: number[], useMod11: boolean): number {
        const sum = this.sumProducts(digits, weights);
        if (useMod11) {
            const rest = sum % 11;
            return rest < 2 ? 0 : 11 - rest;
        }
        return (10 - (sum % 10)) % 10;
    }
}
