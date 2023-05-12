<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class FilledFormStatusEnum extends Enum
{
    const Unacceptable = '0';
    const Acceptable = '1';
    const Waiting = '2';
}
