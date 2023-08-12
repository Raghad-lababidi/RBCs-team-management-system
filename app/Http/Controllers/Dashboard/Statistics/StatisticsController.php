<?php

namespace App\Http\Controllers\Dashboard\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Statistic\AllStatisticRequest;
use App\Services\StatisticsService;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function adminStatistics(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::adminStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function universityStatistics(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::universityStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function facultyStatistics(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::facultyStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function certificationStatistics(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::certificationStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function batchBoardStatistics(AllStatisticRequest $request)
    {
        try {
          return  $success = StatisticsService::batchBoardStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
