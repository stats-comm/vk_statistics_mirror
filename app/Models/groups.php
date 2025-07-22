<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class groups extends Model
{
    use HasFactory;

    public function get_group_id_by_name()
    {
        $name = DB::table("group")
            ->where("id", $this->role_id)
            ->first();
        return $name;
    }
}
