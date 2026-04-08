<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
    use HasFactory;
    
    protected $casts = [
        'quote_date' => 'date',
    ];

    protected $fillable = [
        'quote_no',
        'quote_title',
        'quote_type',
        'quote_date',
        'quote_agencies',
        'quote_pic',
        'quote_status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quotation) {
            if (! $quotation->quote_no) {
                $latest = Quotation::orderBy('id', 'desc')->first();
                $nextNumber = $latest ? intval(substr($latest->quote_no, 2)) + 1 : 1;
                $quotation->quote_no = 'Q-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }

            // Default status
            if (! $quotation->quote_status) {
                $quotation->quote_status = 'Baharu';
            }
        });
    }

    public function formattedCreatedAt(): Attribute
    {
        return Attribute::make(get: fn () => $this->created_at->format('d/m/Y, H:i A'));
    }

    public function formattedUpdatedAt(): Attribute
    {
        return Attribute::make(get: fn () => $this->updated_at->format('d/m/Y, H:i A'));
    }

    public function getQuoteDateFormattedAttribute()
    {
        return $this->quote_date->format('d M Y');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
