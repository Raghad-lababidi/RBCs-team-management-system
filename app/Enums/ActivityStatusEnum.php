<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

final class ActivityStatusEnum extends Enum
{
    const Pending = 'pending'; 
    const Doing = 'doing'; 
    const Finish = 'finished'; 
}
