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
        if($semester === "first")
            return self::First;
        elseif($semester === "second")
            return self::Second;
        elseif($semester === "supplementary")
            return self::Supplementary;
    }
}
