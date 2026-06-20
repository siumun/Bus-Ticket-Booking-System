<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Trip extends Model
{
    use HasFactory;
    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_time',
        'arrival_time',
        'price',
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function route()
    {
        return $this->belongsTo(BusRoute::class, 'route_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getStatusAttribute(){
        if (Carbon::now()->lt($this->departure_time)) {
        return 'upcoming';
    }

    if (Carbon::now()->between($this->departure_time, $this->arrival_time)) {
        return 'departed';
    }

    return 'completed';
    }
}
