<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VK\VkPostsFetcher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;


class VkGroupController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');

        $user = Auth::user();

        if (!$user || !$user->vk_access_token) {
            return response()->json(['error' => 'VK token not found'], 403);
        }

        $vk_access_token = Crypt::decrypt($user->vk_access_token);
        $vk_access_token = json_decode($vk_access_token, true);
        
        $vkFetcher = app()->make(VkPostsFetcher::class, [
            'screenName' => '',
            'vk_access_token' => $vk_access_token,
        ]);

        $groups = $vkFetcher->searchGroups($query);

        return response()->json(
            collect($groups)->map(function ($g) {
                return [
                    'name' => $g['name'],
                    'screen_name' => $g['screen_name'],
                    'photo' => $g['photo_50'] ?? null,
                ];
            })
        );
    }
}
