<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

final class ActivityStatusEnum extends Enum
{
    const ToDo = '0'; 
    const Doing = '1'; 
    const Finish = '2'; 
    const Cancel = '3'; 
}
