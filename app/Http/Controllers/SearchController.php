<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use App\Models\Kin;
use App\Models\Familiar;
use App\Models\Gaian;

class SearchController extends Controller
{
    public function home()
    {
        return inertia('Home', [
            'kin' => Kin::with(['gaian', 'colourist', 'gender', 'species'])->latest()->latest('id')->limit(12)->get(),
            'familiars' => Familiar::with(['gaian', 'colourist', 'species', 'kin'])->latest()->latest('id')->limit(20)->get(),
            'owners' => Gaian::withCount('kin', 'familiar')->latest('id')->limit(4)->get(),
        ]);
    }

    public function kin()
    {
        return inertia('KinList', [
            'kin' => QueryBuilder::for(Kin::class)
                ->with(['gaian', 'colourist', 'gender', 'species'])
                ->join('gaians as colourist', 'kin.colourist_id', '=', 'colourist.id')
                ->join('genders as gender', 'kin.gender_id', '=', 'gender.id')
                ->join('gaians as owner', 'kin.owner_id', '=', 'owner.id')
                ->join('kin_species as species', 'kin.species_id', '=', 'species.id')
                ->select('kin.*', 'species.name as species_name')
                ->allowedFilters('name', 'colourist.name', 'owner.name')
                ->allowedSorts('kin.name', 'kin.birthdate', 'colourist.name', 'gender.name', 'owner.name', 'species.name')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function familiars()
    {
        return inertia('FamiliarList', [
            'familiars' => QueryBuilder::for(Familiar::class)
                ->with(['gaian', 'colourist', 'species', 'kin'])
                ->allowedFilters('name')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function owners()
    {
        return inertia('OwnerList', [
            'owners' => QueryBuilder::for(Gaian::class)
                ->allowedIncludes('kin', 'familiar')
                ->withCount('kin', 'familiar')
                ->allowedFilters('name')
                ->paginate(50)
                ->withQueryString(),
        ]);
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q'));

        if ($term === '') {
            return redirect('/');
        }

        $pattern = '%' . $term . '%';
        $matchesName = fn ($query) => $query->whereLike('name', $pattern);

        $kin = Kin::with(['gaian', 'colourist', 'gender', 'species'])
            ->where(fn ($query) => $query->whereLike('name', $pattern)
                ->orWhereHas('gaian', $matchesName)
                ->orWhereHas('colourist', $matchesName)
                ->orWhereHas('species', $matchesName))
            ->orderBy('name')
            ->paginate(20, ['*'], 'kin_page')
            ->withQueryString();

        $familiars = Familiar::with(['gaian', 'colourist', 'species', 'kin'])
            ->where(fn ($query) => $query->whereLike('name', $pattern)
                ->orWhereHas('gaian', $matchesName)
                ->orWhereHas('colourist', $matchesName)
                ->orWhereHas('species', $matchesName)
                ->orWhereHas('kin', $matchesName))
            ->orderBy('name')
            ->paginate(20, ['*'], 'familiar_page')
            ->withQueryString();

        $owners = Gaian::withCount('kin', 'familiar')
            ->whereLike('name', $pattern)
            ->orderBy('name')
            ->paginate(15, ['*'], 'owner_page')
            ->withQueryString();

        return inertia('SearchResults', [
            'term' => $term,
            'kin' => $kin,
            'familiars' => $familiars,
            'owners' => $owners,
        ]);
    }
}
