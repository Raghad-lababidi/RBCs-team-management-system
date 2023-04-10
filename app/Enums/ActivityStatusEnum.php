<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class ActivityStatusEnum extends Enum
{
    const ToDo = 0;
    const Doing = 1;
    const Finish = 2;
}
