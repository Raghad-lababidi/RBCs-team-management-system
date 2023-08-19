<?php

namespace App\Http\Controllers\API\Team;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bonus\GiveBonusRequest;
use App\Services\BonusService;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    public function give(GiveBonusRequest $request)
    {
        try {
            $success = BonusService::give($request);

            if(!$success) {
                return $this->sendError('لا يمكنك إعطاء نقطة على هذه المهمة، تم إعطاء صاحب المهمة نقطة عليها من قبل.', 500);

            }
            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }
}
