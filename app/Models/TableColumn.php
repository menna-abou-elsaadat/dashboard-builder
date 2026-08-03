<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableColumn extends Model
{
    protected $fillable = ['name', 'data_type'];

    public function projectTable()
    {
        return $this->belongsTo(ProjectTable::class);
    }
}
