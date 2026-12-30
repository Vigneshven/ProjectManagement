<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProjectUser extends Pivot
{
    use HasFactory;

    protected $table = 'project_user';

    public $incrementing = true;

    protected $guarded = [];

    public function isManager(): bool
    {
        return $this->project_role === 'manager';
    }

    public function isMember(): bool
    {
        return $this->project_role === 'member';
    }
}
