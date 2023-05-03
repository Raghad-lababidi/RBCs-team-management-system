<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class FieldTypeEnum extends Enum
{
    const Text = "text";
    const CheckBox = "ckek_box";
    const Number = "number";
    const ItemChoice = "item_choice";
    const DateTime = "date_time";
    const TextArea = "text_area";

}
