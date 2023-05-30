<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class FormStatusEnum extends Enum
{
    const Active = 0;
    const Cancel = 1;
    const Expired = 2;


public static function getStatus($type)
{
    if($type === "active")
        return self::Active;
    elseif($type === "cancel")
        return self::Cancel;
    elseif($type === "expired")
        return self::Expierd;
}

}
