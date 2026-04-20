<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gazebo extends Model
{
    protected $table = 'gazebos';
    protected $fillable = ['nomor_gazebo', 'keterangan'];

    // Relasi ke booking
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'gazebo_id');
    }
}