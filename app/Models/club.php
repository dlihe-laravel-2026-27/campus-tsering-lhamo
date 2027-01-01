<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
    /** @use HasFactory<\Database\Factories\ClubFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

//1 to many 
//1 club can have many events
//event does not have many club ,because 1 event can only belong to 1 event is created by single club
//event belongs to 1 club 
//friday dance,culture -> 1.dance club //event belong to 1 club 
//1.dance club. -> friday dance,culture dance//1 club has many event 