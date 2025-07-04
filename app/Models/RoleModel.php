<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class RoleModel extends SpatieRole
{
    public $table = 'roles';
}
