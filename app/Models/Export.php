<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Filament\Actions\Exports\Models\Export as ModelsExport;

class Export extends ModelsExport
{
    protected $fillable = [
        'completed_at',
        'file_disk',
        'file_name',
        'exporter',
        'processed_rows',
        'total_rows',
        'successful_rows',
        'user_id',
    ];

        /**
     * Get the user's first name.
     */
    protected function directory(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getFileDirectory(),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
