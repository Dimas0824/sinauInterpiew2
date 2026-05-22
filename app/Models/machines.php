<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class machines extends Model
{
    protected $table = 'machines';

    protected $fillable = ['department_id', 'machine_name', 'machine_code', 'location', 'status'];

    // machine belongsTo departmens
    public function departmens()
    {
        return $this->belongsTo(departmens::class, 'department_id');
    }

    // machines hasMany maintenance_requests
    public function maintenance_requests()
    {
        return $this->hasMany(maintenance_requests::class, 'machine_id');
    }
}
