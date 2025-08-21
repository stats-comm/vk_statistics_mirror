<?php

namespace App\Http\Controllers\API;

use App\Exceptions\ErrorException;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;


class APIMetricsController extends BaseController
{
    private $databaseName;

    public function GetUsersGroups(Request $request)
    {
        $user = auth('sanctum')->user();

        // $success["UsersGroups"] = $user->get_users_groups();

        return $this->sendResponse($user->get_users_groups(), 'успех');
    }
    public function GetMetricsUsersGroups(Request $request)
    {
        $user = auth('sanctum')->user();
        return $this->sendResponse($user->get_metrics_users_groups(), 'успех');
    }
}