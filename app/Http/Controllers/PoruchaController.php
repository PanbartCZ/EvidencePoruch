<?php

namespace App\Http\Controllers;

use App\Models\KategoriePoruchy;
use App\Models\Lokace;
use App\Models\Porucha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PoruchaController extends Controller
{
    // Přehled všech poruch
    public function index()
    {
        $poruchy = Porucha::with(['uzivatel', 'kategorie', 'technik'])
            ->orderByDesc('Datum_nahlaseni')
            ->orderByDesc('IDPorucha')
            ->get();

        $kategorie = KategoriePoruchy::orderBy('IDKategorie')->get();
        $technici = User::whereIn('role', ['technik', 'spravce'])
            ->orderBy('surname')
            ->orderBy('name')
            ->get();

        return view('poruchy.index', compact('poruchy', 'kategorie', 'technici'));
    }

    // Formulář pro nahlášení nové poruchy
    public function create()
    {
        $kategorie = KategoriePoruchy::orderBy('IDKategorie')->get();

        return view('poruchy.create', compact('kategorie'));
    }

    // Uložení nové poruchy do databáze (z Dashboardu i z Detailních poruch)
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'Priorita'       => 'required|string|in:Nízká,Střední,Vysoká,Kritická',
            'IDLokace'       => 'required|exists:lokace,IDLokace',
            'Lokace_text'    => 'nullable|string|max:255',
            'Popis'          => 'nullable|string|max:2000',
            'IDKategorie'    => 'required|exists:kategorie_poruch,IDKategorie',
            'Status_poruchy' => 'nullable|string|in:Nové,V řešení,Vyřešeno',
            'IDTechnik'      => 'nullable|exists:users,id',
            'Fotografie'     => 'nullable|array|max:5',
            'Fotografie.*'   => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'Fotografie.array'      => 'Fotografie se nepodařilo zpracovat.',
            'Fotografie.max'        => 'Maximální počet fotografií u jednoho hlášení je 5.',
            'Fotografie.*.uploaded' => 'Fotografii se nepodařilo nahrát (soubor je pravděpodobně příliš velký).',
            'Fotografie.*.image'    => 'Příloha musí být obrázek.',
            'Fotografie.*.mimes'    => 'Fotografie musí být ve formátu JPG, PNG nebo WebP.',
            'Fotografie.*.max'      => 'Každá fotografie může mít maximálně 10 MB.',
        ]);

        // Běžný uživatel může vložit poruchu VŽDY jen jako "Nové" bez přiřazeného technika
        $status = ($user && $user->isStaff())
            ? ($validated['Status_poruchy'] ?? 'Nové')
            : 'Nové';

        $technikId = ($user && $user->isStaff())
            ? (($validated['IDTechnik'] ?? null) ?: null)
            : null;

        $misto = Lokace::findOrFail($validated['IDLokace']);

        // Vlastní upřesnění místa ("Jiné") se přidá na konec cesty
        $text = trim($validated['Lokace_text'] ?? '');
        $lokace = $misto->plnaCesta();
        if ($text !== '') {
            $lokace .= ' › ' . $text;
        }

        $porucha = Porucha::create([
            'Status_poruchy'  => $status,
            'Priorita'        => $validated['Priorita'],
            'Lokace'          => $lokace,
            'Lokace_text'     => $text !== '' ? $text : null,
            'IDLokace'        => $misto->IDLokace,
            'Popis'           => $validated['Popis'] ?? null,
            'Datum_nahlaseni' => now(),
            'IDUzivatel'      => $user->id,
            'IDKategorie'     => $validated['IDKategorie'],
            'IDTechnik'       => $technikId,
        ]);

        // Uložení všech přiložených fotografií
        foreach ($request->file('Fotografie', []) as $soubor) {
            $porucha->fotografie()->create([
                'Cesta' => $soubor->store('poruchy', 'public'),
            ]);
        }

        if ($request->input('redirect_to') === 'home') {
            return redirect()->route('home')->with('success', 'Porucha byla úspěšně nahlášena.');
        }

        return redirect()->route('poruchy.index')->with('success', 'Porucha byla úspěšně nahlášena.');
    }

    // Detail poruchy včetně řešení
    public function show($id)
    {
        $porucha = Porucha::with(['uzivatel', 'kategorie', 'technik', 'reseni', 'fotografie'])->findOrFail($id);
        $technici = User::whereIn('role', ['technik', 'spravce'])
            ->orderBy('surname')
            ->orderBy('name')
            ->get();

        return view('poruchy.show', compact('porucha', 'technici'));
    }

    // Úprava poruchy (z modálu na Dashboardu i z Detailu poruchy - jen technik a správce)
    public function update(Request $request, $id)
    {
        abort_unless($request->user()?->isStaff(), 403, 'Nemáte oprávnění upravovat poruchu.');

        $porucha = Porucha::findOrFail($id);

        $validated = $request->validate([
            'Status_poruchy' => 'required|string|in:Nové,V řešení,Vyřešeno',
            'Priorita'       => 'required|string|in:Nízká,Střední,Vysoká,Kritická',
            'IDLokace'       => 'nullable|exists:lokace,IDLokace',
            'Lokace_text'    => 'nullable|string|max:255',
            'Popis'          => 'nullable|string|max:2000',
            'IDKategorie'    => 'sometimes|required|exists:kategorie_poruch,IDKategorie',
            'IDTechnik'      => 'nullable|exists:users,id',
        ]);

        $updateData = [
            'Status_poruchy' => $validated['Status_poruchy'],
            'Priorita'       => $validated['Priorita'],
            'IDTechnik'      => $validated['IDTechnik'] ?: null,
        ];

        // Místo se mění jen tehdy, když bylo v pickeru něco vybráno
        if (!empty($validated['IDLokace'])) {
            $misto = Lokace::findOrFail($validated['IDLokace']);

            $text = trim($validated['Lokace_text'] ?? '');
            $lokace = $misto->plnaCesta();
            if ($text !== '') {
                $lokace .= ' › ' . $text;
            }

            $updateData['IDLokace']    = $misto->IDLokace;
            $updateData['Lokace']      = $lokace;
            $updateData['Lokace_text'] = $text !== '' ? $text : null;
        }

        if (array_key_exists('Popis', $validated)) {
            $updateData['Popis'] = $validated['Popis'];
        }
        if (array_key_exists('IDKategorie', $validated)) {
            $updateData['IDKategorie'] = $validated['IDKategorie'];
        }

        $porucha->update($updateData);

        if ($request->input('redirect_to') === 'home') {
            return redirect()->route('home')->with('success', 'Porucha byla aktualizována.');
        }

        return redirect()->route('poruchy.show', $porucha->IDPorucha)
            ->with('success', 'Stav a údaje poruchy byly aktualizovány.');
    }

    // Smazání poruchy (jen správce)
    public function destroy(Request $request, $id)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Smazat poruchu může pouze správce.');

        $porucha = Porucha::with('fotografie')->findOrFail($id);

        foreach ($porucha->fotografie as $foto) {
            Storage::disk('public')->delete($foto->Cesta);
        }

        $porucha->delete();

        if ($request->input('redirect_to') === 'home') {
            return redirect()->route('home')->with('success', 'Porucha byla úspěšně smazána.');
        }

        return redirect()->route('poruchy.index')->with('success', 'Porucha byla úspěšně smazána.');
    }
}
