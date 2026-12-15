<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Database\Eloquent\Collection;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use App\Models\Kin;
use App\Models\Familiar;
use App\Models\Gaian;

class OwnerController extends Controller
{
    public function index($slug)
    {
        $kin = QueryBuilder::for(Kin::class)
            ->whereHas('gaian', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->with(['gaian', 'colourist', 'gender', 'species'])
            ->join('gaians as colourist', 'kin.colourist_id', '=', 'colourist.id')
            ->join('genders as gender', 'kin.gender_id', '=', 'gender.id')
            ->join('gaians as owner', 'kin.owner_id', '=', 'owner.id')
            ->join('kin_species as species', 'kin.species_id', '=', 'species.id')
            ->select('kin.*', 'species.name as species_name')
            ->allowedFilters('name', 'colourist.name', 'gaian.name')
            ->allowedSorts('kin.name', 'kin.birthdate', 'colourist.name', 'gender.name', 'owner.name', 'species.name')
            ->paginate(20, ['*'], 'kin_page', null)
            ->withQueryString();

        $familiars = QueryBuilder::for(Familiar::class)
            ->whereHas('gaian', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->with(['gaian', 'colourist', 'species', 'kin'])
            ->paginate(20, ['*'], 'familiar_page', null)
            ->withQueryString();

        $owner = Gaian::where('slug', $slug)->first();

        return inertia('Owner', [
            'kin' => $kin,
            'owner' => $owner,
            'familiars' => $familiars
        ]);
    }

    public function create()
    {
        return inertia('Admin/Owner/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $data['slug'] = SlugService::createSlug(Gaian::class, 'slug', $data['name'], ['unique' => false]);

        if (Gaian::where('slug', $data['slug'])->exists()) {
            throw ValidationException::withMessages(['name' => "An owner with the slug \"{$data['slug']}\" already exists."]);
        }

        Gaian::create($data + [
            'is_colourist' => 0,
            'kin_count' => null,
            'coloured_kin_count' => null,
        ]);

        return Redirect::route('admin.owner.create')->with('flash.banner', 'Owner created successfully!');
    }
}
