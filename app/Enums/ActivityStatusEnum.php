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
    const Cancel = 3;

    public static function getStatus($type)
    {
        if($type === "to_do")
            return self::ToDo;
        elseif($type === "doing")
            return self::Doing;
        elseif($type === "finish")
            return self::Finish;
        elseif($type === "cancel")
            return self::Cancel;
    }
}
