<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Band;
use App\Http\Requests\StoreBandRequest;
use App\Http\Resources\BandResource;

class BandController extends Controller
{
    public function index()
    {
        $bands = Band::all();
        return BandResource::collection($bands);
    }

    public function show(Band $band)
    {
        return new BandResource($band);
    }

    public function store(StoreBandRequest $request)
    {
        $band = Band::create($request->validated());
        return new BandResource($band);
    }

    public function update(StoreBandRequest $request, Band $band)
    {
        $band->update($request->validated());
        return new BandResource($band);
    }

    public function destroy(Band $band)
    {
        $band->delete();
        return response(null, 204);
    }
}

?>