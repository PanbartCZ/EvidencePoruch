<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Lokace;

class Porucha extends Model
{
    use HasFactory;

    protected $table = 'poruchy';
    protected $primaryKey = 'IDPorucha';

    protected $fillable = [
    'Status_poruchy',
    'Priorita',
    'Lokace',
    'Lokace_text',
    'IDLokace',       
    'Popis',
    'Fotografie',
    'Datum_nahlaseni',
    'IDUzivatel',
    'IDKategorie',
    'IDTechnik',
];
protected $appends = ['lokace_cesta'];
    protected function casts(): array
    {
        return [
            'Datum_nahlaseni' => 'datetime',
        ];
    }

    // Veřejná URL fotografie (null, pokud k hlášení žádná není)
    public function getFotografieUrlAttribute(): ?string
    {
        return $this->Fotografie ? asset('storage/' . $this->Fotografie) : null;
    }
    public function getLokaceCestaAttribute(): array
{
    $cesta = [];
    $misto = $this->IDLokace ? Lokace::find($this->IDLokace) : null;

    while ($misto) {
        array_unshift($cesta, $misto->IDLokace);
        $misto = $misto->IDRodic ? Lokace::find($misto->IDRodic) : null;
    }

    return $cesta;
}

    public function uzivatel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'IDUzivatel', 'id');
    }

    public function kategorie(): BelongsTo
    {
        return $this->belongsTo(KategoriePoruchy::class, 'IDKategorie', 'IDKategorie');
    }

    public function technik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'IDTechnik', 'id');
    }

    public function reseni(): HasMany
    {
        return $this->hasMany(Reseni::class, 'IDPorucha', 'IDPorucha');
    }
    public function lokace()
{
    return $this->belongsTo(Lokace::class, 'IDLokace', 'IDLokace');
}
}
