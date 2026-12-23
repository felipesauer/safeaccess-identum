<?php

declare(strict_types=1);

use SafeAccess\Identum\Assets\IE\IEValidation;
use SafeAccess\Identum\Assets\IE\StateEnum;
use SafeAccess\Identum\Exceptions\InvalidStateRuleException;
use SafeAccess\Identum\Exceptions\ValidationException;

describe(IEValidation::class, function () {

    it('should be able validate IE - AC', function () {
        expect((new IEValidation('0151926231074', StateEnum::AC))->isValid())->toBeTrue();
        expect((new IEValidation('0177883464106', StateEnum::AC))->isValid())->toBeTrue();

        expect((new IEValidation('0151926231075', StateEnum::AC))->isValid())->toBeFalse();
        expect((new IEValidation('015192623107', StateEnum::AC))->isValid())->toBeFalse();
        expect((new IEValidation('0000000000000', StateEnum::AC))->isValid())->toBeFalse();
        expect((new IEValidation('0251926231074', StateEnum::AC))->isValid())->toBeFalse();
        expect((new IEValidation('0151926231084', StateEnum::AC))->isValid())->toBeFalse();
    });

    it('should be able validate IE - AL', function () {
        expect((new IEValidation('249615797', StateEnum::AL))->isValid())->toBeTrue();
        expect((new IEValidation('240000030', StateEnum::AL))->isValid())->toBeTrue();

        expect((new IEValidation('249615796', StateEnum::AL))->isValid())->toBeFalse();
        expect((new IEValidation('24961579', StateEnum::AL))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::AL))->isValid())->toBeFalse();
        expect((new IEValidation('239615797', StateEnum::AL))->isValid())->toBeFalse();
    });

    it('should be able validate IE - AM', function () {
        expect((new IEValidation('041162765', StateEnum::AM))->isValid())->toBeTrue();

        expect((new IEValidation('041162764', StateEnum::AM))->isValid())->toBeFalse();
        expect((new IEValidation('04116276', StateEnum::AM))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::AM))->isValid())->toBeFalse();
        expect((new IEValidation('051162765', StateEnum::AM))->isValid())->toBeFalse();
    });

    it('should be able validate IE - AP', function () {
        expect((new IEValidation('031348440', StateEnum::AP))->isValid())->toBeTrue();
        expect((new IEValidation('030170071', StateEnum::AP))->isValid())->toBeTrue();

        expect((new IEValidation('031348441', StateEnum::AP))->isValid())->toBeFalse();
        expect((new IEValidation('03134844', StateEnum::AP))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::AP))->isValid())->toBeFalse();

        expect((new IEValidation('030000012', StateEnum::AP))->isValid())->toBeTrue();
        expect((new IEValidation('030170011', StateEnum::AP))->isValid())->toBeTrue();
        expect((new IEValidation('030200008', StateEnum::AP))->isValid())->toBeTrue();

        expect((new IEValidation('041348440', StateEnum::AP))->isValid())->toBeFalse();
        expect((new IEValidation('030170010', StateEnum::AP))->isValid())->toBeFalse();
        expect((new IEValidation('030170020', StateEnum::AP))->isValid())->toBeTrue();
    });

    it('should be able validate IE - BA', function () {
        expect((new IEValidation('100000306', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('873570662', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('10000063', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('160000005', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('190000066', StateEnum::BA))->isValid())->toBeTrue();

        expect((new IEValidation('100000307', StateEnum::BA))->isValid())->toBeFalse();
        expect((new IEValidation('10000030', StateEnum::BA))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::BA))->isValid())->toBeFalse();

        // Valid only under the old rules (digit sum of each product, second digit for 8 digits).
        expect((new IEValidation('153189458', StateEnum::BA))->isValid())->toBeFalse();
        expect((new IEValidation('827282694', StateEnum::BA))->isValid())->toBeFalse();
    });

    it('validates the SINTEGRA examples for BA (123456-63, 612345-57, 1000003-06)', function () {
        expect((new IEValidation('123456-63', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('612345-57', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('1000003-06', StateEnum::BA))->isValid())->toBeTrue();
    });

    it('rejects a one-digit change to the SINTEGRA examples for BA', function () {
        foreach (['12345663', '61234557', '100000306'] as $valid) {
            for ($i = 0; $i < strlen($valid); $i++) {
                $mutated = $valid;
                $mutated[$i] = (string) (((int) $valid[$i] + 1) % 10);
                expect((new IEValidation($mutated, StateEnum::BA))->isValid())->toBeFalse();
            }
        }
    });

    it('picks the BA module from the first digit of an 8-digit IE', function () {
        // First digit 6: module 11, even though the second digit is 1.
        expect((new IEValidation('61234557', StateEnum::BA))->isValid())->toBeTrue();
        // First digit 1: module 10, even though the second digit is 6 or 7.
        expect((new IEValidation('16000067', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('17000011', StateEnum::BA))->isValid())->toBeTrue();
    });

    it('picks the BA module from the second digit of a 9-digit IE', function () {
        // First digit 6, second digit 1: module 10.
        expect((new IEValidation('610000085', StateEnum::BA))->isValid())->toBeTrue();
    });

    it('handles BA module 11 rest 0 and module 10 sum ending in 0', function () {
        expect((new IEValidation('60000140', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('10001080', StateEnum::BA))->isValid())->toBeTrue();
    });

    it('handles BA module 11 rest 2 (dv 9) in either check digit', function () {
        expect((new IEValidation('70000429', StateEnum::BA))->isValid())->toBeTrue();
        expect((new IEValidation('160001898', StateEnum::BA))->isValid())->toBeTrue();
    });

    it('should be able validate IE - CE', function () {
        expect((new IEValidation('224901168', StateEnum::CE))->isValid())->toBeTrue();

        expect((new IEValidation('224901169', StateEnum::CE))->isValid())->toBeFalse();
        expect((new IEValidation('22490116', StateEnum::CE))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::CE))->isValid())->toBeFalse();
    });

    it('should be able validate IE - DF', function () {
        expect((new IEValidation('0758107589725', StateEnum::DF))->isValid())->toBeTrue();
        expect((new IEValidation('0740805495120', StateEnum::DF))->isValid())->toBeTrue();

        expect((new IEValidation('0758107589726', StateEnum::DF))->isValid())->toBeFalse();
        expect((new IEValidation('075810758972', StateEnum::DF))->isValid())->toBeFalse();
        expect((new IEValidation('0000000000000', StateEnum::DF))->isValid())->toBeFalse();

        expect((new IEValidation('0658107589725', StateEnum::DF))->isValid())->toBeFalse();
        expect((new IEValidation('0758107589735', StateEnum::DF))->isValid())->toBeFalse();
    });

    it('should be able validate IE - ES', function () {
        expect((new IEValidation('898021650', StateEnum::ES))->isValid())->toBeTrue();

        expect((new IEValidation('898021651', StateEnum::ES))->isValid())->toBeFalse();
        expect((new IEValidation('89802165', StateEnum::ES))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::ES))->isValid())->toBeFalse();
    });

    it('should be able validate IE - GO', function () {
        expect((new IEValidation('209644419', StateEnum::GO))->isValid())->toBeTrue();
        expect((new IEValidation('200000039', StateEnum::GO))->isValid())->toBeTrue();

        expect((new IEValidation('209644418', StateEnum::GO))->isValid())->toBeFalse();
        expect((new IEValidation('20964441', StateEnum::GO))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::GO))->isValid())->toBeFalse();

        expect((new IEValidation('101031051', StateEnum::GO))->isValid())->toBeTrue();
        expect((new IEValidation('200000080', StateEnum::GO))->isValid())->toBeTrue();
        expect((new IEValidation('200000020', StateEnum::GO))->isValid())->toBeTrue();
    });

    it('should be able validate IE - MA', function () {
        expect((new IEValidation('122107985', StateEnum::MA))->isValid())->toBeTrue();

        expect((new IEValidation('122107984', StateEnum::MA))->isValid())->toBeFalse();
        expect((new IEValidation('12210798', StateEnum::MA))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::MA))->isValid())->toBeFalse();

        expect((new IEValidation('132107985', StateEnum::MA))->isValid())->toBeFalse();
    });

    it('should be able validate IE - MG', function () {
        expect((new IEValidation('7908930932562', StateEnum::MG))->isValid())->toBeTrue();
        expect((new IEValidation('2034280802330', StateEnum::MG))->isValid())->toBeTrue();

        expect((new IEValidation('7908930932563', StateEnum::MG))->isValid())->toBeFalse();
        expect((new IEValidation('790893093256', StateEnum::MG))->isValid())->toBeFalse();
        expect((new IEValidation('0000000000000', StateEnum::MG))->isValid())->toBeFalse();
        expect((new IEValidation('7908930932572', StateEnum::MG))->isValid())->toBeFalse();
    });

    it('should be able validate IE - MS', function () {
        expect((new IEValidation('285164562', StateEnum::MS))->isValid())->toBeTrue();

        expect((new IEValidation('285164563', StateEnum::MS))->isValid())->toBeFalse();
        expect((new IEValidation('28516456', StateEnum::MS))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::MS))->isValid())->toBeFalse();

        expect((new IEValidation('295164562', StateEnum::MS))->isValid())->toBeFalse();
    });

    it('should be able validate IE - MT', function () {
        expect((new IEValidation('49602225160', StateEnum::MT))->isValid())->toBeTrue();

        expect((new IEValidation('49602225161', StateEnum::MT))->isValid())->toBeFalse();
        expect((new IEValidation('4960222516', StateEnum::MT))->isValid())->toBeFalse();
        expect((new IEValidation('00000000000', StateEnum::MT))->isValid())->toBeFalse();
    });

    it('should be able validate IE - PA', function () {
        expect((new IEValidation('153804912', StateEnum::PA))->isValid())->toBeTrue();

        expect((new IEValidation('153804913', StateEnum::PA))->isValid())->toBeFalse();
        expect((new IEValidation('15380491', StateEnum::PA))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::PA))->isValid())->toBeFalse();

        expect((new IEValidation('163804912', StateEnum::PA))->isValid())->toBeFalse();
    });

    it('should be able validate IE - PB', function () {
        expect((new IEValidation('870337858', StateEnum::PB))->isValid())->toBeTrue();

        expect((new IEValidation('870337859', StateEnum::PB))->isValid())->toBeFalse();
        expect((new IEValidation('87033785', StateEnum::PB))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::PB))->isValid())->toBeFalse();
    });

    it('should be able validate IE - PI', function () {
        expect((new IEValidation('362398496', StateEnum::PI))->isValid())->toBeTrue();

        expect((new IEValidation('362398497', StateEnum::PI))->isValid())->toBeFalse();
        expect((new IEValidation('36239849', StateEnum::PI))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::PI))->isValid())->toBeFalse();
    });

    it('should be able validate IE - PR', function () {
        expect((new IEValidation('5614714010', StateEnum::PR))->isValid())->toBeTrue();

        expect((new IEValidation('5614714011', StateEnum::PR))->isValid())->toBeFalse();
        expect((new IEValidation('561471401', StateEnum::PR))->isValid())->toBeFalse();
        expect((new IEValidation('0000000000', StateEnum::PR))->isValid())->toBeFalse();
        expect((new IEValidation('5614714910', StateEnum::PR))->isValid())->toBeFalse();
    });

    it('should be able validate IE - RJ', function () {
        expect((new IEValidation('87144836', StateEnum::RJ))->isValid())->toBeTrue();

        expect((new IEValidation('87144837', StateEnum::RJ))->isValid())->toBeFalse();
        expect((new IEValidation('8714483', StateEnum::RJ))->isValid())->toBeFalse();
        expect((new IEValidation('00000000', StateEnum::RJ))->isValid())->toBeFalse();
    });

    it('should be able validate IE - RN (9 e 10 dígitos, prefixo 20)', function () {
        expect((new IEValidation('208876057', StateEnum::RN))->isValid())->toBeTrue();
        expect((new IEValidation('2049262019', StateEnum::RN))->isValid())->toBeTrue();
        expect((new IEValidation('2047114640', StateEnum::RN))->isValid())->toBeTrue();

        expect((new IEValidation('212194671', StateEnum::RN))->isValid())->toBeFalse();
        expect((new IEValidation('208876058', StateEnum::RN))->isValid())->toBeFalse();
        expect((new IEValidation('2049262018', StateEnum::RN))->isValid())->toBeFalse();
        expect((new IEValidation('200000000', StateEnum::RN))->isValid())->toBeFalse();
        expect((new IEValidation('2000000000', StateEnum::RN))->isValid())->toBeFalse();
        expect((new IEValidation('', StateEnum::RN))->isValid())->toBeFalse();
    });

    it('should be able validate IE - RO (14 atual e 9 legado)', function () {
        expect((new IEValidation('27304477352498', StateEnum::RO))->isValid())->toBeTrue();
        expect((new IEValidation('153354635', StateEnum::RO))->isValid())->toBeTrue();
        expect((new IEValidation('000000001', StateEnum::RO))->isValid())->toBeTrue();

        expect((new IEValidation('27304477352499', StateEnum::RO))->isValid())->toBeFalse();
        expect((new IEValidation('153354636', StateEnum::RO))->isValid())->toBeFalse();
        expect((new IEValidation('15335463', StateEnum::RO))->isValid())->toBeFalse();
        expect((new IEValidation('00000000000000', StateEnum::RO))->isValid())->toBeFalse();
    });

    it('should be able validate IE - RR', function () {
        expect((new IEValidation('040837043', StateEnum::RR))->isValid())->toBeTrue();

        expect((new IEValidation('040837044', StateEnum::RR))->isValid())->toBeFalse();
        expect((new IEValidation('04083704', StateEnum::RR))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::RR))->isValid())->toBeFalse();
    });

    it('should be able validate IE - RS', function () {
        expect((new IEValidation('2243658792', StateEnum::RS))->isValid())->toBeTrue();

        expect((new IEValidation('2243658793', StateEnum::RS))->isValid())->toBeFalse();
        expect((new IEValidation('224365879', StateEnum::RS))->isValid())->toBeFalse();
        expect((new IEValidation('22436587920', StateEnum::RS))->isValid())->toBeFalse();
        expect((new IEValidation('0000000000', StateEnum::RS))->isValid())->toBeFalse();

        // Valid only under the old weights.
        expect((new IEValidation('2556206567', StateEnum::RS))->isValid())->toBeFalse();

        // Rest 0 and 1 give 0; rest 2 gives 9.
        expect((new IEValidation('0000000140', StateEnum::RS))->isValid())->toBeTrue();
        expect((new IEValidation('0000000060', StateEnum::RS))->isValid())->toBeTrue();
        expect((new IEValidation('0000000019', StateEnum::RS))->isValid())->toBeTrue();
    });

    it('validates the SINTEGRA example for RS (224/3658792)', function () {
        expect((new IEValidation('224/3658792', StateEnum::RS))->isValid())->toBeTrue();
    });

    it('rejects a one-digit change to the SINTEGRA example for RS', function () {
        $valid = '2243658792';
        for ($i = 0; $i < strlen($valid); $i++) {
            $mutated = $valid;
            $mutated[$i] = (string) (((int) $valid[$i] + 1) % 10);
            expect((new IEValidation($mutated, StateEnum::RS))->isValid())->toBeFalse();
        }
    });

    it('should be able validate IE - SC', function () {
        expect((new IEValidation('144260913', StateEnum::SC))->isValid())->toBeTrue();

        expect((new IEValidation('144260914', StateEnum::SC))->isValid())->toBeFalse();
        expect((new IEValidation('14426091', StateEnum::SC))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::SC))->isValid())->toBeFalse();
    });

    it('should be able validate IE - SE', function () {
        expect((new IEValidation('496123289', StateEnum::SE))->isValid())->toBeTrue();

        expect((new IEValidation('496123280', StateEnum::SE))->isValid())->toBeFalse();
        expect((new IEValidation('49612328', StateEnum::SE))->isValid())->toBeFalse();
        expect((new IEValidation('000000000', StateEnum::SE))->isValid())->toBeFalse();
    });

    it('should be able validate IE - SP (industrial e produtor rural)', function () {
        expect((new IEValidation('000000010005', StateEnum::SP))->isValid())->toBeTrue();
        expect((new IEValidation('343173197450', StateEnum::SP))->isValid())->toBeFalse();

        expect((new IEValidation('343173196450', StateEnum::SP))->isValid())->toBeTrue();
        expect((new IEValidation('343173196451', StateEnum::SP))->isValid())->toBeFalse();

        expect((new IEValidation('P199163724045', StateEnum::SP))->isValid())->toBeTrue();
        expect((new IEValidation('P199163725045', StateEnum::SP))->isValid())->toBeFalse();

        expect((new IEValidation('P199163724046', StateEnum::SP))->isValid())->toBeTrue();
        expect((new IEValidation('P000000010000', StateEnum::SP))->isValid())->toBeTrue();

        expect((new IEValidation('34317319645', StateEnum::SP))->isValid())->toBeFalse();
        expect((new IEValidation('P19916372404', StateEnum::SP))->isValid())->toBeFalse();

        expect((new IEValidation('000000000000', StateEnum::SP))->isValid())->toBeFalse();
        expect((new IEValidation('P000000000000', StateEnum::SP))->isValid())->toBeFalse();
    });

    it('should be able validate IE - TO (9 e 11 dígitos, pos 3–4 especiais)', function () {
        expect((new IEValidation('620150955', StateEnum::TO))->isValid())->toBeTrue();
        expect((new IEValidation('73033149820', StateEnum::TO))->isValid())->toBeTrue();

        expect((new IEValidation('73033149821', StateEnum::TO))->isValid())->toBeFalse();
        expect((new IEValidation('73083149820', StateEnum::TO))->isValid())->toBeFalse();
        expect((new IEValidation('62015095', StateEnum::TO))->isValid())->toBeFalse();
    });

    it('should be able validate IE - PE (14 atual e 9 legado com 2 DVs)', function () {
        expect((new IEValidation('18100100000049', StateEnum::PE))->isValid())->toBeTrue();
        expect((new IEValidation('81771222257676', StateEnum::PE))->isValid())->toBeTrue();
        expect((new IEValidation('055976506', StateEnum::PE))->isValid())->toBeTrue();
        expect((new IEValidation('000000604', StateEnum::PE))->isValid())->toBeTrue();

        expect((new IEValidation('18100100000040', StateEnum::PE))->isValid())->toBeFalse();
        expect((new IEValidation('055976507', StateEnum::PE))->isValid())->toBeFalse();
        expect((new IEValidation('05597650', StateEnum::PE))->isValid())->toBeFalse();
        expect((new IEValidation('11111111111111', StateEnum::PE))->isValid())->toBeFalse();
        expect((new IEValidation('055976516', StateEnum::PE))->isValid())->toBeFalse();

        // Valid only under the old 14-digit weights.
        expect((new IEValidation('16622857667318', StateEnum::PE))->isValid())->toBeFalse();
        expect((new IEValidation('32753541965640', StateEnum::PE))->isValid())->toBeFalse();

        // 14 digits: rest 0 gives 1, rest 1 gives 0, rest 2 gives 9.
        expect((new IEValidation('00000000000141', StateEnum::PE))->isValid())->toBeTrue();
        expect((new IEValidation('00000000000060', StateEnum::PE))->isValid())->toBeTrue();
        expect((new IEValidation('00000000000019', StateEnum::PE))->isValid())->toBeTrue();
    });

    it('validates the SINTEGRA 14-digit example for PE (18.1.001.0000004-9)', function () {
        expect((new IEValidation('18.1.001.0000004-9', StateEnum::PE))->isValid())->toBeTrue();
    });

    it('rejects a one-digit change to the SINTEGRA 14-digit example for PE', function () {
        $valid = '18100100000049';
        for ($i = 0; $i < strlen($valid); $i++) {
            $mutated = $valid;
            $mutated[$i] = (string) (((int) $valid[$i] + 1) % 10);
            expect((new IEValidation($mutated, StateEnum::PE))->isValid())->toBeFalse();
        }
    });

    it('should throw for unknown state (no mapped rule)', function () {
        expect(fn () => new IEValidation('123456789', 0))
            ->toThrow(InvalidStateRuleException::class, 'ie: unknown_uf');
    });

    it('whitelist() overrides invalid result', function () {
        expect((new IEValidation('209644418', StateEnum::GO))->allowList(['209644418'])->isValid())->toBeTrue();
    });

    it('blacklist() overrides valid result', function () {
        expect((new IEValidation('209644419', StateEnum::GO))->denyList(['209644419'])->isValid())->toBeFalse();
    });

    it('validateOrFail() returns true when valid', function () {
        expect((new IEValidation('209644419', StateEnum::GO))->validateOrFail())->toBeNull();
    });

    it('validateOrFail() throws ValidationException when invalid', function () {
        expect(fn () => (new IEValidation('209644418', StateEnum::GO))->validateOrFail())
            ->toThrow(ValidationException::class, 'ie: bad_check_digit');
    });

    it('validateOrFail() respects whitelist and blacklist', function () {
        expect((new IEValidation('209644418', StateEnum::GO))->allowList(['209644418'])->validateOrFail())->toBeNull();
        expect(fn () => (new IEValidation('209644419', StateEnum::GO))->denyList(['209644419'])->validateOrFail())
            ->toThrow(ValidationException::class);
    });

    describe('state given as a UF abbreviation or a string of digits', function () {
        foreach (StateEnum::cases() as $case) {
            $uf = $case->name;
            $lower = strtolower($uf);
            it("reads '{$uf}', '{$lower}' and '{$case->value}' as {$uf}", function () use ($case, $uf, $lower) {
                $value = IEValidation::generate($case);

                foreach ([$uf, $lower, " {$uf} ", (string) $case->value] as $state) {
                    $result = (new IEValidation($value, $state))->validate();
                    expect($result->valid)->toBeTrue();
                    expect($result->meta?->uf)->toBe($uf);
                }
            });
        }

        it('generates for a state given as UF or digits', function () {
            expect((new IEValidation(IEValidation::generate('sp'), StateEnum::SP))->isValid())->toBeTrue();
            expect((new IEValidation(IEValidation::generate('31'), StateEnum::MG))->isValid())->toBeTrue();
        });

        $unknown = [
            'XX' => 'XX',
            'empty' => '',
            'blank' => '  ',
            'inner space' => 'S P',
            'trailing digit' => 'SP1',
            'unused code' => '99',
            'hex digits' => '0x23',
            'exponent' => '5e1',
            'enum method name' => 'cases',
        ];

        foreach ($unknown as $label => $state) {
            it("rejects an unknown state ({$label})", function () use ($state) {
                expect(fn () => new IEValidation('343173196450', $state))
                    ->toThrow(InvalidStateRuleException::class);
                expect(fn () => IEValidation::generate($state))
                    ->toThrow(InvalidStateRuleException::class);
            });
        }
    });
});
