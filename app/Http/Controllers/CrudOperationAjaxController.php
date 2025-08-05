<?php

namespace App\Http\Controllers;

use App\Models\CrudOperationNormal;
use Illuminate\Http\Request;

class CrudOperationAjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $recorddetails = CrudOperationNormal::pagination(10);
        $crudOperationNormal = CrudOperationNormal::all();
        return view('ajaxcrud.index', [
            'crudOperationNormal' => $crudOperationNormal
        ]);
        // return view('normalcrud.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'nullable|string|max:255'
        ]);

        $data = CrudOperationNormal::create($request->only(['fname', 'lname']));
        /**
         * CrudOperationNormal::create([
         *       'fname'=>$request->fname,
         *       'lname'=>$request->lname,
         *]);
         */
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = CrudOperationNormal::findOrFail($id);

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'nullable|string|max:255'
        ]);

        $record = CrudOperationNormal::findOrFail($id);

        $hasChanges = false;

        if ($request->filled('fname') && $request->input('fname') !== $record->fname) {
            $record->fname = $request->input('fname');
            $hasChanges = true;
        }

        if ($request->filled('lname') && $request->input('lname') !== $record->lname) {
            $record->lname = $request->input('lname');
            $hasChanges = true;
        }

        if ($hasChanges) {
            $record->save();
            return response()->json($record);
        }
        return response()->json(['message' => "No Changes detected"]);
    }

    public function updateFname(Request $request, $detailsID)
    {
        $request->validate([
            'fname' => 'string|max:255',
        ]);

        $record = CrudOperationNormal::findOrFail($detailsID);

        $hasChanges = false;

        if ($request->filled('fname') && $request->input('fname') !== $record->fname) {
            $record->fname = $request->input('fname');
            $hasChanges = true;
        }

        if ($hasChanges) {
            $record->save();
            return response()->json($record);
        }

        // return response()->json(['message' => "No Changes detected"]);

    }

    public function updateLname(Request $request, $detailsID)
    {
        $request->validate([
            'lname' => 'string|max:255'
        ]);

        $record = CrudOperationNormal::findOrFail($detailsID);

        $hasChanges = false;

        if ($request->filled('lname') && $request->input('lname') !== $record->lname) {
            $record->lname = $request->input('lname');
            $hasChanges = true;
        }

        if ($hasChanges) {
            $record->save();
            return response()->json($record);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        CrudOperationNormal::destroy($id);
        return response()->json(['success' => true]);
    }
}
