<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data;

class DataController extends Controller
{
    public function getAll()
    {
        $data = Data::all();
        return response()->json($data);
    }

    public function getItem($id)
    {
        $data = Data::where('id', '=', $id)->get();

        if (!empty($data)) {
            return response()->json($data);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function create(Request $request)
    {
        $data = new Data;
        $data->nama = $request->nama;
        $data->save();

        return response()->json(["message" => 'Data dibuat'], 201);
    }
    
    public function update(Request $request, String $id)
    {
        if (Data::where('id', '=', $id)->exists()) {
            $data = Data::where('id', '=', $id)->first();
            $data->nama = is_null($request->nama) ? $data->nama : $request->nama;
            $data->save();

            return response()->json(["message" => 'Data diperbaharui'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function delete($id)
    {
        if (Data::where('id', '=', $id)->exists()) {
            $data = Data::where('id', '=', $id)->first();
            $data->delete();
            
            return response()->json(["message" => 'Data dihapus'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }
}
