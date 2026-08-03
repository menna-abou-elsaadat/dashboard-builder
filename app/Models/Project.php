<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['user_id', 'name'];

    public function tables()
    {
        return $this->hasMany(ProjectTable::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function relatedTables()
    {
        return $this->hasManyThrough(ProjectTable::class, ProjectTableRelationship::class, 'project_id', 'id', 'id', 'related_table_id');
    }
}
