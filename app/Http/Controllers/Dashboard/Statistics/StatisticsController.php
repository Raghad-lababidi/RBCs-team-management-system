<?php

namespace App\Http\Controllers\Dashboard\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Statistic\AllStatisticRequest;
use App\Services\StatisticsService;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function showDefault(AllStatisticRequest $request)
    {
        try {
            $success = StatisticsService::showDefault($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
    
    public function adminStatistics(AllStatisticRequest $request)
    {
        try {
            $success = StatisticsService::adminStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function universityStatistics(AllStatisticRequest $request)
    {
        try {
            $user = auth()->user();
            $success = StatisticsService::universityStatistics($user->university_id);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function facultyStatistics(AllStatisticRequest $request)
    {
        try {
            $success = StatisticsService::facultyStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function certificationStatistics(AllStatisticRequest $request)
    {
        try {
            $success = StatisticsService::certificationStatistics($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function groupBoardStatistics(AllStatisticRequest $request)
    {
        $user = auth()->user();
        $group_first_year = $user->university_start_date->first_year;
        $group_second_year = $user->university_start_date->second_year;

        try {
            $success = StatisticsService::groupBoardStatistics($user->faculty_id, $group_first_year, $group_second_year);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
