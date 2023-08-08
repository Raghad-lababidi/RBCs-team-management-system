<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class WarningTypeEnum extends Enum
{
    const Stimulation = 0;
    const Warning = 1;
    const Punishment = 2;
}
