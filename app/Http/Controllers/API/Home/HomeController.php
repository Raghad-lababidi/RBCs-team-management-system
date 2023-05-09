<?php

namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Http\Requests\Home\GetHomeRequest;
use App\Services\HomeService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function getHome(GetHomeRequest $request)
    {
        try {
            $user_id = auth()->user()->id;
            
            $success = HomeService::getMobileHome($request, $user_id);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
    
}
