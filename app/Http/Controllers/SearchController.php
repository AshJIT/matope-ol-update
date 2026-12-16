<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Controllers\Concerns\FiltersListings;
use App\Models\Kin;
use App\Models\Familiar;
use App\Models\Owner;

class SearchController extends Controller
{
    use FiltersListings;

    public function home()
    {
        return inertia('Home', [
            'kin' => Kin::with(['owner', 'colourist', 'gender', 'species'])->latest()->latest('id')->limit(12)->get(),
            'familiars' => Familiar::with(['owner', 'colourist', 'species', 'kin'])->latest()->latest('id')->limit(20)->get(),
            'owners' => Owner::withCount('kin', 'familiar')->latest('id')->limit(4)->get(),
        ]);
    }

    public function kin()
    {
        return inertia('KinList', [
            'kin' => $this->filteredKin(Kin::query())->paginate(20)->withQueryString(),
            'options' => $this->kinOptions(Kin::query()),
        ]);
    }

    public function familiars()
    {
        return inertia('FamiliarList', [
            'familiars' => $this->filteredFamiliars(Familiar::query())->paginate(20)->withQueryString(),
            'options' => $this->familiarOptions(Familiar::query()),
        ]);
    }

    public function owners()
    {
        return inertia('OwnerList', [
            'owners' => QueryBuilder::for(Owner::class)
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

        $matchingNames = fn ($query) => $query
            ->whereLike('name', $pattern)
            ->orderByRaw(
                'CASE WHEN name = ? THEN 0 WHEN name LIKE ? THEN 1 WHEN name LIKE ? THEN 2 ELSE 3 END',
                [$term, $term . '%', '% ' . $term . '%']
            )
            ->orderBy('name');

        $kin = Kin::with(['owner', 'colourist', 'gender', 'species'])
            ->tap($matchingNames)
            ->paginate(20, ['*'], 'kin_page')
            ->withQueryString();

        $familiars = Familiar::with(['owner', 'colourist', 'species', 'kin'])
            ->tap($matchingNames)
            ->paginate(20, ['*'], 'familiar_page')
            ->withQueryString();

        $owners = Owner::withCount('kin', 'familiar')
            ->tap($matchingNames)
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
