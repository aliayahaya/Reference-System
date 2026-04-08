<?php

namespace App\Models;

use App\Models\Quotation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_name',
        'agency_phone'
    ];

    public function formattedCreatedAt(): Attribute 
    { 
        return Attribute::make(get: fn() => $this->created_at->format('d/m/Y, H:i A')); 
    } 

    public function formattedUpdatedAt(): Attribute 
    { 
        return Attribute::make(get: fn() => $this->updated_at->format('d/m/Y, H:i A')); 
    }
    
    public function quotations(): HasMany 
    {
        return $this->hasMany(Quotation::class);
    }
}
