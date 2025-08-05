<?php

namespace App\Http\Controllers\API;

use App\Models\CrudOperationNormal;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CrudOperationAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(CrudOperationNormal::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'nullable|string|max:255'
        ]);

        $product = CrudOperationNormal::create($validated);
        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $details = CrudOperationNormal::find($id);
        if (!$details)
            return response()->json(['message' => 'Product not found'], 404);

        return response()->json($details, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'nullable|string|max:255'
        ]);

        $details = CrudOperationNormal::find($id);
        if (!$details)
            return response()->json(['message' => 'Product not found'], 404);

        $hasChanges = false;

        if ($request->filled('fname') && $request->input('fname') !== $details->fname) {
            $details->fname = $request->input('fname');
            $hasChanges = true;
        }

        if ($request->filled('lname') && $request->input('lname') !== $details->lname) {
            $details->lname = $request->input('lname');
            $hasChanges = true;
        }

        if ($hasChanges) {
            $details->save();
            return response()->json($details);
        }

        // $details->update($validated);
        // return response()->json($details, 200);
    }

    public function updateFname(Request $request, string $detailsID)
    {
        $request->validate([
            'fname' => 'string|max:255'
        ]);

        $details = CrudOperationNormal::findOrFail($detailsID);

        if (!$details){
            return response()->json(['message' => 'Product not found'], 404);
        }
        $hasChanges = false;

        if ($request->filled('fname') && $request->input('fname') !== $details->fname) {
            $details->fname = $request->input('fname');
            $hasChanges = true;
        }

        if ($hasChanges) {
            $details->save();
            return response()->json($details);
        }

        // $details->update($validated);
        // return response()->json($details, 200);
    }

    public function updateLname(Request $request, string $detailsID)
    {
        $request->validate([
            'lname' => 'nullable|string|max:255'
        ]);

        $details = CrudOperationNormal::findOrFail($detailsID);
        if (!$details){
         return response()->json(['message' => 'Product not found'], 404);   
        }

        $hasChanges = false;

        if ($request->input('lname') !== $details->lname) {
            $details->lname = $request->input('lname');
            $hasChanges = true;
        }
        else{
            return response()->json(['message' => 'Last name is either blank or same.'], 404);
        }

        if ($hasChanges) {
            $details->save();
            return response()->json($details);
        }

        // $details->update($validated);
        // return response()->json($details, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $details = CrudOperationNormal::find($id);
        if (!$details)
            return response()->json(['message' => 'Product not found'], 404);

        $details->delete();
        return response()->json(['message' => 'Product deleted'], 200);
    }
}
