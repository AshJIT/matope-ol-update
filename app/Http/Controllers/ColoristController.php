<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FiltersListings;

class ColoristController extends Controller
{
    use FiltersListings;

    public function index($slug, $type = null)
    {
        return $this->ownerListing('colorist', 'colourist_id', $slug, $type);
    }
}
