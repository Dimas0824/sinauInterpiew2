<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class departmens extends Model
{
    protected $table = 'departemens';

    protected $fillable = ['name', 'code'];

    // relation with machines, departemens hasMany machines
    public function machines()
    {
        return $this->hasMany(machines::class, 'department_id');
    }
}
