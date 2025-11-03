<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'person_id',
        'item',
        'description',
        'url',
        'priority'
    ];
    
    protected $casts = [
        'priority' => 'integer',
    ];
    
    public function person()
    {
        return $this->belongsTo(Person::class);
    }
    
    public function scopeOrderedByPriority($query)
    {
        return $query->orderBy('priority');
    }
    
    public static function getMaxItemsPerPerson()
    {
        return 5;
    }
}
