<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class DocumentTypeEnum extends Enum
{
    const VOLUNTEER = 0;
    const EXPERIENCE = 1;
    const RECOMMENDATION = 2;
    const TRAINING = 3;

    public static function getStatus($type)
    {
        if($type === "volunteer")
            return self::VOLUNTEER;
        elseif($type === "experience")
            return self::EXPERIENCE;
        elseif($type === "recommendation")
            return self::RECOMMENDATION;
        elseif($type === "training")
            return self::TRAINING;
            
    }
}
