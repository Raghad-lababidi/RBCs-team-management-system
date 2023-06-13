<?php

namespace App\Http\Controllers\Dashboard\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Statistic\AllStatisticRequest;
use App\Services\StatisticsService;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function show(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::show($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
