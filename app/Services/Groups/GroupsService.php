<?php 

namespace App\Services\Groups;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

use App\Repositories\GroupsRepository;
use App\Models\User;

class GroupsService
{
    public function __construct(protected GroupsRepository $repository) {}

    public function getUsersGroups (int $userId) {
        $groups = $this->repository->getUsersGroups($userId);
        foreach ($groups as $gr) {
            if (!$gr->updated_at) {
                continue;
            }
            $updated_at = Carbon::parse($gr->updated_at);
            $gr->updated_at = $updated_at->setTimeZone(User::find($userId)->timezone);
        }
        return $groups;
    }
}