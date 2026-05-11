<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'capacity', 'available'];


    public function meets()
    {
        return $this->hasMany(Meet::class);
    }

    public function conflict(string $start, string $end, int $meetId = null)
    {
        return $this->meets()->where('start_time', '<', $end)->where('end_time', '>', $start)->when($meetId, function ($query, $meetId) {
            $query->where('id', '!=', $meetId);
        })->exists();
    }
}
