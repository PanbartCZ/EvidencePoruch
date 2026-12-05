<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokace extends Model
{
    protected $table = 'lokace';
    protected $primaryKey = 'IDLokace';
    protected $fillable = ['IDRodic', 'Nazev', 'Typ', 'Poradi', 'Aktivni'];

    public function rodic()  { return $this->belongsTo(Lokace::class, 'IDRodic', 'IDLokace'); }
    public function deti()   { return $this->hasMany(Lokace::class, 'IDRodic', 'IDLokace')->orderBy('Poradi'); }
    public function plnaCesta(): string
{
    $casti = [];
    for ($l = $this; $l; $l = $l->rodic) array_unshift($casti, $l->Nazev);
    return implode(' › ', $casti);
}

public function idCesty(): array
{
    $ids = [];
    for ($l = $this; $l; $l = $l->rodic) array_unshift($ids, $l->IDLokace);
    return $ids;
}
}
