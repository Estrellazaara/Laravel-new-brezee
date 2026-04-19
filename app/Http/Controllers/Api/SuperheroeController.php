<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Superheroe;

class SuperheroeController extends Controller
{
    public function index()
    {
        $superheroes = Superheroe::with('universe')->get();
        return response()->json([
            'status'      => true,
            'message'     => 'Superheroes retrieved successfully',
            'superheroes' => $superheroes
        ], 200, [], JSON_PRETTY_PRINT);
    }

    public function getSuperhero($id)
    {
        $superheroe = Superheroe::with('universe')->find($id);
        if ($superheroe) {
            return response()->json([
                'status'     => true,
                'message'    => 'Superhero retrieved successfully',
                'superheroe' => $superheroe
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Superhero not found'
            ]);
        }
    }

    public function createSuperhero(Request $request)
    {
        $superheroe = Superheroe::create([
            'name'        => $request->name,
            'real_name'   => $request->real_name,
            'gender'      => $request->gender,
            'universe_id' => $request->universe_id,
        ]);
        return response()->json([
            'status'     => true,
            'message'    => 'Superhero created successfully',
            'superheroe' => $superheroe
        ]);
    }

    public function updateSuperhero(Request $request, $id)
    {
        $superheroe = Superheroe::find($id);
        if ($superheroe) {
            $superheroe->update([
                'name'        => $request->name,
                'real_name'   => $request->real_name,
                'gender'      => $request->gender,
                'universe_id' => $request->universe_id,
            ]);
            return response()->json([
                'status'     => true,
                'message'    => 'Superhero updated successfully',
                'superheroe' => $superheroe
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Superhero not found'
            ]);
        }
    }

    public function deleteSuperhero($id)
    {
        $superheroe = Superheroe::find($id);
        if ($superheroe) {
            $superheroe->delete();
            return response()->json([
                'status'  => true,
                'message' => 'Superhero deleted successfully'
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Superhero not found'
            ]);
        }
    }
}