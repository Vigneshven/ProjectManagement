<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget',
        'client_name',
        'technology',
    ];
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
