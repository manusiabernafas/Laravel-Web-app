<?php

namespace App\Http\Controllers;

use App\Crud;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Faker\Generator;

class CrudsController extends Controller
{
    public function index()
    {
        return response(Crud::all()->jsonSerialize(), Response::HTTP_OK);
    }

    public function create(Request $request, Generator $faker)
    {
        $crud = new Crud();
        $name = trim($request->input('name', ''));
        $crud->name = !empty($name) ? $name : $faker->lexify('????????');

        $color = $request->input('color', '');
        $allowedColors = ['blue', 'red', 'green'];
        if (in_array(strtolower($color), $allowedColors)) {
            $crud->color = strtolower($color);
        } else {
            $crud->color = $allowedColors[array_rand($allowedColors)];
        }

        $crud->save();

        return response($crud->jsonSerialize(), Response::HTTP_CREATED);
    }

    public function update(Request $request, $crud)
    {
        $item = Crud::findOrFail($crud);
        $item->color = $request->color;
        $item->save();

        return response(null, Response::HTTP_OK);
    }

    public function destroy($crud)
    {
        Crud::destroy($crud);

        return response(null, Response::HTTP_OK);
    }
}
