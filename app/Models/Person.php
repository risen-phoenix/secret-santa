<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'email', 'is_active', 'rsvp'];
    
    protected $casts = [
        'is_active' => 'boolean',
        'rsvp' => 'boolean',
    ];
    
    public function givenAssignments()
    {
        return $this->hasMany(Assignment::class, 'giver_id');
    }
    
    public function receivedAssignments()
    {
        return $this->hasMany(Assignment::class, 'receiver_id');
    }
    
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class)->orderBy('priority');
    }
    
    public function hasAssignmentForYear($year)
    {
        return $this->givenAssignments()->where('assignment_year', $year)->exists();
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeRsvp($query)
    {
        return $query->where('rsvp', true);
    }
    
    public function scopeAvailableForYear($query, $year)
    {
        return $query->active()->rsvp()
            ->whereDoesntHave('givenAssignments', function ($q) use ($year) {
                $q->where('assignment_year', $year);
            });
    }
}
