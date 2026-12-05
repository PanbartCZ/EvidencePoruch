<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokace;

class LokaceController extends Controller
{
    public function deti(?int $id = null)
{
    $q = Lokace::where('Aktivni', true);
    $id ? $q->where('IDRodic', $id) : $q->whereNull('IDRodic');

    return $q->orderBy('Poradi')->get(['IDLokace', 'Nazev', 'Typ']);
}
}
