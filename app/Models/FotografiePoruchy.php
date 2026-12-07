<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotografiePoruchy extends Model
{
    use HasFactory;

    protected $table = 'fotografie_poruch';
    protected $primaryKey = 'IDFotografie';

    protected $fillable = [
        'IDPorucha',
        'Cesta',
    ];

    // Veřejná URL fotografie
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->Cesta);
    }

    public function porucha(): BelongsTo
    {
        return $this->belongsTo(Porucha::class, 'IDPorucha', 'IDPorucha');
    }
}
