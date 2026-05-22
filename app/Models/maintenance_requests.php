<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class maintenance_requests extends Model
{
    protected $table = 'maintenance_requests';

    protected $fillable = ['machine_id', 'title', 'description', 'priority', 'status', 'reported_by', 'reported_at'];

    // maintenance_requests belongsTo machines
    public function machines()
    {
        return $this->belongsTo(machines::class, 'machine_id');
    }
}
