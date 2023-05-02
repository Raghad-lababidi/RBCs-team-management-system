<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class SemesterEnum extends Enum
{
    const First = '1';
    const Second = '2';
    const Supplementary = '3';
}
