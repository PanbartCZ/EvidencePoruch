<?php

namespace App\Http\Controllers;

use App\Models\Lokace;
use App\Models\Porucha;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokaceController extends Controller
{
    private const TYPY = ['budova', 'cast', 'patro', 'mistnost'];

    // Pro výběr místa při hlášení poruchy (jen aktivní položky)
    public function deti(?int $id = null)
    {
        $q = Lokace::where('Aktivni', true);
        $id ? $q->where('IDRodic', $id) : $q->whereNull('IDRodic');

        return $q->orderBy('Poradi')->get(['IDLokace', 'Nazev', 'Typ']);
    }

    // ===== Správa místností (jen správce - hlídají routy middleware role:spravce) =====

    public function sprava()
    {
        $vse = Lokace::orderBy('Poradi')->orderBy('Nazev')->get();
        $podleRodice = $vse->groupBy(fn ($l) => $l->IDRodic ?? 0);
        $pocty = Porucha::whereNotNull('IDLokace')
            ->selectRaw('IDLokace, COUNT(*) as pocet')
            ->groupBy('IDLokace')
            ->pluck('pocet', 'IDLokace');

        // Strom převedený na plochý seznam i s úrovní zanoření
        $radky = [];
        $projdi = function (int $rodic, int $uroven) use (&$projdi, &$radky, $podleRodice, $pocty) {
            foreach ($podleRodice->get($rodic, collect()) as $l) {
                $radky[] = [
                    'lokace'  => $l,
                    'uroven'  => $uroven,
                    'deti'    => $podleRodice->get($l->IDLokace, collect())->count(),
                    'poruchy' => (int) ($pocty[$l->IDLokace] ?? 0),
                ];
                $projdi($l->IDLokace, $uroven + 1);
            }
        };
        $projdi(0, 0);

        return view('sprava-lokaci', ['radky' => $radky]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'IDRodic' => 'nullable|integer|exists:lokace,IDLokace',
            'Nazev'   => 'required|string|max:255',
            'Typ'     => ['required', Rule::in(self::TYPY)],
            'Poradi'  => 'nullable|integer|min:0|max:65535',
        ]);

        $data['Nazev'] = trim($data['Nazev']);
        $rodic = $data['IDRodic'] ?? null;

        if ($this->existuje($rodic, $data['Nazev'])) {
            return back()->withInput()->with('error', 'Na stejné úrovni už položka s tímto názvem existuje.');
        }

        $data['Poradi'] = $data['Poradi'] ?? ((int) Lokace::where('IDRodic', $rodic)->max('Poradi') + 1);
        $data['Aktivni'] = true;

        Lokace::create($data);

        return redirect()->route('sprava-lokaci')->with('success', "Položka „{$data['Nazev']}“ byla přidána.");
    }

    public function update(Request $request, Lokace $lokace)
    {
        $data = $request->validate([
            'Nazev'  => 'required|string|max:255',
            'Typ'    => ['required', Rule::in(self::TYPY)],
            'Poradi' => 'nullable|integer|min:0|max:65535',
        ]);

        $data['Nazev'] = trim($data['Nazev']);
        $data['Poradi'] = $data['Poradi'] ?? $lokace->Poradi;
        $data['Aktivni'] = $request->boolean('Aktivni');

        if ($data['Nazev'] !== $lokace->Nazev && $this->existuje($lokace->IDRodic, $data['Nazev'], $lokace->IDLokace)) {
            return back()->with('error', 'Na stejné úrovni už položka s tímto názvem existuje.');
        }

        $prejmenovano = $data['Nazev'] !== $lokace->Nazev;
        $lokace->update($data);

        // Poruchy si ukládají celou cestu jako text - po přejmenování ji přepočítáme
        if ($prejmenovano) {
            $this->prepocitejCesty($lokace->refresh());
        }

        return redirect()->route('sprava-lokaci')->with('success', 'Změny byly uloženy.');
    }

    public function destroy(Lokace $lokace)
    {
        if (Lokace::where('IDRodic', $lokace->IDLokace)->exists()) {
            return back()->with('error', 'Položka má podřízené místnosti. Nejdřív smažte je, nebo ji jen deaktivujte.');
        }

        if (Porucha::where('IDLokace', $lokace->IDLokace)->exists()) {
            return back()->with('error', 'K této položce jsou přiřazené poruchy, smazat ji nelze. Deaktivujte ji místo toho.');
        }

        $nazev = $lokace->Nazev;
        $lokace->delete();

        return redirect()->route('sprava-lokaci')->with('success', "Položka „{$nazev}“ byla smazána.");
    }

    private function existuje(?int $rodic, string $nazev, ?int $krome = null): bool
    {
        return Lokace::where('IDRodic', $rodic)
            ->where('Nazev', $nazev)
            ->when($krome, fn ($q) => $q->where('IDLokace', '!=', $krome))
            ->exists();
    }

    private function prepocitejCesty(Lokace $lokace): void
    {
        Porucha::where('IDLokace', $lokace->IDLokace)->update(['Lokace' => $lokace->plnaCesta()]);

        foreach (Lokace::where('IDRodic', $lokace->IDLokace)->get() as $dite) {
            $this->prepocitejCesty($dite);
        }
    }
}
