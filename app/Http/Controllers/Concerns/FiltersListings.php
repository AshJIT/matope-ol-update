<?php

namespace App\Http\Controllers\Concerns;

use App\Models\FamiliarSpecies;
use App\Models\Owner;
use App\Models\Gender;
use App\Models\KinSpecies;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Familiar;
use App\Models\Kin;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

trait FiltersListings
{
    protected function filteredKin(Builder $base): QueryBuilder
    {
        return QueryBuilder::for(clone $base)
            ->with(['owner', 'colourist', 'gender', 'species'])
            ->allowedFilters(
                AllowedFilter::exact('colorist', 'colourist_id'),
                AllowedFilter::exact('species', 'species_id'),
                AllowedFilter::exact('gender', 'gender_id'),
            )
            ->allowedSorts('id', 'name', 'birthdate')
            ->defaultSort('birthdate', 'id');
    }

    protected function filteredFamiliars(Builder $base): QueryBuilder
    {
        return QueryBuilder::for(clone $base)
            ->with(['owner', 'colourist', 'species', 'kin'])
            ->allowedFilters(
                AllowedFilter::exact('colorist', 'colourist_id'),
                AllowedFilter::exact('species', 'familiar_species_id'),
            )
            ->allowedSorts('id', 'name')
            ->defaultSort('id');
    }

    /**
     * Shared owner/colorist kin or familiars; a null $type picks kin, or familiars if they have no kin.
     */
    protected function ownerListing(string $role, string $column, string $slug, ?string $type)
    {
        $owner = Owner::where('slug', $slug)->firstOrFail();
        $kin = Kin::where($column, $owner->id);
        $familiars = Familiar::where($column, $owner->id);
        $counts = ['kin' => (clone $kin)->count(), 'familiars' => (clone $familiars)->count()];
        $type ??= $counts['kin'] === 0 && $counts['familiars'] > 0 ? 'familiars' : 'kin';

        return inertia('OwnerListing', [
            'owner' => $owner,
            'role' => $role,
            'type' => $type,
            'counts' => $counts,
            'results' => ($type === 'kin' ? $this->filteredKin($kin) : $this->filteredFamiliars($familiars))
                ->paginate(20)
                ->withQueryString(),
            'options' => $type === 'kin' ? $this->kinOptions($kin) : $this->familiarOptions($familiars),
        ]);
    }

    protected function kinOptions(Builder $base): array
    {
        return [
            'colorists' => $this->coloristsOf($base),
            'species' => KinSpecies::orderBy('name')->get(['id', 'name']),
            'genders' => Gender::orderBy('name')->get(['id', 'name']),
        ];
    }

    protected function familiarOptions(Builder $base): array
    {
        return [
            'colorists' => $this->coloristsOf($base),
            'species' => FamiliarSpecies::orderBy('name')->get(['id', 'name']),
        ];
    }

    private function coloristsOf(Builder $base)
    {
        return Owner::whereIn('id', (clone $base)->select('colourist_id'))->orderBy('name')->get(['id', 'name']);
    }

}
