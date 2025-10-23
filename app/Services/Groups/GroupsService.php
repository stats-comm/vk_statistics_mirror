<?php 

namespace App\Services\Groups;

use Illuminate\Support\Facades\DB;

use App\Repositories\GroupsRepository;


class GroupsService
{
    public function __construct(protected GroupsRepository $repository) {}

    public function getUsersGroups (int $userId) {
        return $this->repository->getUsersGroups($userId);
    }
}