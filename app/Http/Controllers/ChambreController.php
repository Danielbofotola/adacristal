<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChambreRequest;
use App\Http\Resources\ChambreResource;
use App\Models\Chambre;
use Illuminate\Http\Response;

class ChambreController extends Controller
{
    public function store(StoreChambreRequest $request)
    {
        $data = $request->validated();

        $chambre = Chambre::create($data);

        return (new ChambreResource($chambre))->response()->setStatusCode(Response::HTTP_CREATED);
    }
}
