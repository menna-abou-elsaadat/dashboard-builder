<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTable extends Model
{
    protected $fillable = ['name', 'relationships', 'related_table_id'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function columns()
    {
        return $this->hasMany(TableColumn::class);
    }
}
