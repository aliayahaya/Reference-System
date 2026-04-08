<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $casts = [ 
        'invoice_date' => 'date', 
    ];

    protected $fillable = [
        'invoice_no',
        'invoice_title', 
        'invoice_amount',
        'invoice_type', 
        'invoice_date', 
        'invoice_agencies', 
        'invoice_status'
    ]; 

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {

            // Default status
            if (!$invoice->invoice_status) {
                $invoice->invoice_status = 'Baharu';
            }
        });
    }

    public function formattedCreatedAt(): Attribute 
    { 
        return Attribute::make(get: fn() => $this->created_at->format('d/m/Y, H:i A')); 
    } 

    public function formattedUpdatedAt(): Attribute 
    { 
        return Attribute::make(get: fn() => $this->updated_at->format('d/m/Y, H:i A')); 
    } 

     public function getInvoiceDateFormattedAttribute()
    {
        return $this->invoice_date->format('d M Y');
    }
}
