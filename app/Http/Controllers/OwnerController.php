<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Cviebrock\EloquentSluggable\Services\SlugService;
use App\Http\Controllers\Concerns\FiltersListings;
use App\Models\Owner;

class OwnerController extends Controller
{
    use FiltersListings;

    public function index($slug, $type = null)
    {
        return $this->ownerListing('owner', 'owner_id', $slug, $type);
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

        $data['slug'] = SlugService::createSlug(Owner::class, 'slug', $data['name'], ['unique' => false]);

        if (Owner::where('slug', $data['slug'])->exists()) {
            throw ValidationException::withMessages(['name' => "An owner with the slug \"{$data['slug']}\" already exists."]);
        }

        Owner::create($data + [
            'is_colourist' => 0,
            'kin_count' => null,
            'coloured_kin_count' => null,
        ]);

        return Redirect::route('admin.owner.create')->with('flash.banner', 'Owner created successfully!');
    }
}
