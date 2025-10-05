<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Project;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'priority'];

    public function projects()
    {
        return $this->belongsToMany(Project::class)
            ->withTimestamps();
    }

}
