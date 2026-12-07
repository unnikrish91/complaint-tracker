<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()  { 
        return response()->json([['id' => 1, 'title' => 'Unpaid salary', 'status' => 'open']]); 
    }
    public function show(string $id) { 
        return response()->json(['id' => $id, 'title' => 'Unpaid salary', 'status' => 'open']); 
    }
    public function store(Request $request) { 
        return response()->json(['message' => 'created', 'data' => $request->all()], 201); 
    }
    public function stats() { 
        return response()->json(['total' => 10, 'open' => 4, 'closed' => 6]); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
