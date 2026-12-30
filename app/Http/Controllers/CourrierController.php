<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Division;
use App\Models\TypeCourrier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CourrierController extends Controller
{
    public function depart(Request $request): View
    {
        return $this->renderDirection($request, Courrier::DIRECTION_DEPART);
    }

    public function arrivee(Request $request): View
    {
        return $this->renderDirection($request, Courrier::DIRECTION_ARRIVEE);
    }

    protected function renderDirection(Request $request, string $direction): View
    {
        $query = Courrier::with(['typeCourrier', 'division'])
            ->where('direction', $direction)
            ->orderByDesc('date_courrier')
            ->orderByDesc('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('numero_courrier', 'like', "%{$search}%")
                    ->orWhere('numero_arrivee', 'like', "%{$search}%")
                    ->orWhere('correspondant', 'like', "%{$search}%")
                    ->orWhere('objet', 'like', "%{$search}%")
                    ->orWhere('observation', 'like', "%{$search}%");
            });
        }

        $courriers = $query->paginate(8)->withQueryString();
        $types = TypeCourrier::orderBy('libelle')->get();
        $divisions = Division::orderBy('code')->get();

        $editing = null;
        if ($editId = $request->query('edit')) {
            $editing = Courrier::where('direction', $direction)->find($editId);
        }

        return view('courriers.manage', compact(
            'direction',
            'courriers',
            'types',
            'divisions',
            'editing'
        ));
    }

    public function search(Request $request): View
    {
        $query = Courrier::with(['typeCourrier', 'division'])
            ->orderByDesc('date_courrier')
            ->orderByDesc('id');

        if ($numero = trim((string) $request->query('numero_courrier', ''))) {
            $query->where('numero_courrier', 'like', "%{$numero}%");
        }

        if (in_array($request->query('direction'), [Courrier::DIRECTION_DEPART, Courrier::DIRECTION_ARRIVEE], true)) {
            $query->where('direction', $request->query('direction'));
        }

        if ($typeId = $request->query('type_courrier_id')) {
            $query->where('type_courrier_id', $typeId);
        }

        if ($divisionId = $request->query('division_id')) {
            $query->where('division_id', $divisionId);
        }

        if ($dateDebut = $request->query('date_debut')) {
            $query->whereDate('date_courrier', '>=', $dateDebut);
        }

        if ($dateFin = $request->query('date_fin')) {
            $query->whereDate('date_courrier', '<=', $dateFin);
        }

        if ($keyword = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('correspondant', 'like', "%{$keyword}%")
                    ->orWhere('objet', 'like', "%{$keyword}%")
                    ->orWhere('observation', 'like', "%{$keyword}%")
                    ->orWhere('numero_arrivee', 'like', "%{$keyword}%");
            });
        }

        $courriers = $query->paginate(15)->withQueryString();
        $types = TypeCourrier::orderBy('libelle')->get();
        $divisions = Division::orderBy('code')->get();

        return view('courriers.search', compact('courriers', 'types', 'divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $direction = $request->input('direction', Courrier::DIRECTION_DEPART);

        $validated = $request->validate([
            'direction' => ['required', Rule::in([Courrier::DIRECTION_DEPART, Courrier::DIRECTION_ARRIVEE])],
            'numero_courrier' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courriers', 'numero_courrier')->where('direction', $direction),
            ],
            'numero_arrivee' => ['nullable', 'string', 'max:50'],
            'date_courrier' => ['required', 'date'],
            'type_courrier_id' => ['required', 'exists:type_courriers,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'correspondant' => ['required', 'string', 'max:255'],
            'objet' => ['required', 'string', 'max:255'],
            'observation' => ['nullable', 'string', 'max:2000'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'numero_courrier.required' => 'Le numéro du courrier est obligatoire.',
            'numero_courrier.unique' => 'Ce numéro de courrier existe déjà pour ce registre.',
            'date_courrier.required' => 'La date est obligatoire.',
            'type_courrier_id.required' => 'Veuillez sélectionner un type de courrier.',
            'division_id.required' => 'Veuillez sélectionner une division.',
            'correspondant.required' => 'Veuillez indiquer le destinataire ou l\'expéditeur.',
            'objet.required' => 'L\'objet du courrier est obligatoire.',
            'fichier.mimes' => 'Le document doit être au format PDF, JPG ou PNG.',
            'fichier.max' => 'La taille du document ne doit pas dépasser 10 Mo.',
        ]);

        if ($direction === Courrier::DIRECTION_DEPART) {
            $validated['numero_arrivee'] = null;
        }

        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $validated['fichier_path'] = $file->store('courriers', 'local');
            $validated['fichier_nom_original'] = $file->getClientOriginalName();
        }

        unset($validated['fichier']);
        $validated['user_id'] = Auth::id();

        Courrier::create($validated);

        return redirect()
            ->route($direction === Courrier::DIRECTION_DEPART ? 'courriers.depart' : 'courriers.arrivee')
            ->with('success', 'Le courrier a été enregistré avec succès.');
    }

    public function update(Request $request, Courrier $courrier): RedirectResponse
    {
        $validated = $request->validate([
            'numero_courrier' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courriers', 'numero_courrier')
                    ->where('direction', $courrier->direction)
                    ->ignore($courrier->id),
            ],
            'numero_arrivee' => ['nullable', 'string', 'max:50'],
            'date_courrier' => ['required', 'date'],
            'type_courrier_id' => ['required', 'exists:type_courriers,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'correspondant' => ['required', 'string', 'max:255'],
            'objet' => ['required', 'string', 'max:255'],
            'observation' => ['nullable', 'string', 'max:2000'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'numero_courrier.required' => 'Le numéro du courrier est obligatoire.',
            'numero_courrier.unique' => 'Ce numéro de courrier existe déjà pour ce registre.',
            'fichier.mimes' => 'Le document doit être au format PDF, JPG ou PNG.',
            'fichier.max' => 'La taille du document ne doit pas dépasser 10 Mo.',
        ]);

        if ($courrier->isDepart()) {
            $validated['numero_arrivee'] = null;
        }

        if ($request->hasFile('fichier')) {
            if ($courrier->fichier_path && Storage::disk('local')->exists($courrier->fichier_path)) {
                Storage::disk('local')->delete($courrier->fichier_path);
            }

            $file = $request->file('fichier');
            $validated['fichier_path'] = $file->store('courriers', 'local');
            $validated['fichier_nom_original'] = $file->getClientOriginalName();
        }

        unset($validated['fichier']);
        $courrier->update($validated);

        return redirect()
            ->route($courrier->isDepart() ? 'courriers.depart' : 'courriers.arrivee')
            ->with('success', 'Le courrier a été mis à jour avec succès.');
    }

    public function destroy(Courrier $courrier): RedirectResponse
    {
        $direction = $courrier->direction;

        if ($courrier->fichier_path && Storage::disk('local')->exists($courrier->fichier_path)) {
            Storage::disk('local')->delete($courrier->fichier_path);
        }

        $courrier->delete();

        return redirect()
            ->route($direction === Courrier::DIRECTION_DEPART ? 'courriers.depart' : 'courriers.arrivee')
            ->with('success', 'Le courrier a été supprimé avec succès.');
    }

    public function download(Courrier $courrier): StreamedResponse|RedirectResponse
    {
        if (! $courrier->fichier_path || ! Storage::disk('local')->exists($courrier->fichier_path)) {
            return back()->with('error', 'Aucune pièce jointe trouvée pour ce courrier.');
        }

        $downloadName = $courrier->fichier_nom_original ?: basename($courrier->fichier_path);

        return Storage::disk('local')->download($courrier->fichier_path, $downloadName);
    }

    public function storeType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:100', 'unique:type_courriers,libelle'],
        ], [
            'libelle.required' => 'Veuillez saisir le nom du type de courrier.',
            'libelle.unique' => 'Ce type de courrier existe déjà.',
        ]);

        TypeCourrier::create([
            'libelle' => trim($validated['libelle']),
        ]);

        return back()->with('success', 'Nouveau type de courrier ajouté.');
    }

    public function storeDivision(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:divisions,code'],
            'nom' => ['required', 'string', 'max:150'],
        ], [
            'code.required' => 'Veuillez saisir le code de la division.',
            'code.unique' => 'Ce code de division existe déjà.',
            'nom.required' => 'Veuillez saisir le nom complet de la division.',
        ]);

        Division::create([
            'code' => mb_strtoupper(trim($validated['code'])),
            'nom' => trim($validated['nom']),
        ]);

        return back()->with('success', 'Nouvelle division ajoutée.');
    }
}
