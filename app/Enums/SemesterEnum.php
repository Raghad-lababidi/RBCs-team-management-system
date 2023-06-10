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

    public static function getStatus($semester)
    {
        if($type === "first")
            return self::First;
        elseif($type === "second")
            return self::Second;
        elseif($type === "supplementary")
            return self::Supplementary;
    }
}
