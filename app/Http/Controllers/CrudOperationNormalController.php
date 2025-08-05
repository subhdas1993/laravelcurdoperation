<?php

namespace App\Http\Controllers;

use App\Models\CrudOperationNormal;
use Illuminate\Http\Request;

class CrudOperationNormalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $recorddetails = CrudOperationNormal::pagination(10);
        $crudOperationNormal = CrudOperationNormal::all();
        return view('normalcrud.index', [
            'crudOperationNormal' => $crudOperationNormal
        ]);
        // return view('normalcrud.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('normalcrud.create');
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

        CrudOperationNormal::create($request->only(['fname', 'lname']));
        /**
         * CrudOperationNormal::create([
         *       'fname'=>$request->fname,
         *       'lname'=>$request->lname,
         *]);
         */
        return redirect('/normalcrud')->with('status', 'Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $crudOperationNormal = CrudOperationNormal::findOrFail($id);

        return view('normalcrud.show', compact('crudOperationNormal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $crudOperationNormal = CrudOperationNormal::findOrFail($id);

        return view('normalcrud.edit', compact('crudOperationNormal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'string|max:255'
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
            return redirect()->route('/normalcrud')->with('success', 'Updated successfully!');
        }

        return redirect()->route('/normalcrud')->with('info', 'No changes detected.');
    }

    public function updateFname(Request $request, $detailsID){
        $request->validate([
            'fname' => 'string|max:255',
        ]);

        $record = CrudOperationNormal::findOrFail($detailsID);

        $hasChanges = false;

        if ($request->filled('fname') && $request->input('fname') !== $record->fname) {
            $record->fname = $request->input('fname');
            $hasChanges = true;
        }
        else{
            // return redirect()->route('/normalcrud')->with('failed', 'Same first name');
            return redirect()->back()->with('info', 'No changes detected.');
            // return redirect()->back()->with('failed', 'Same first name');
        }

        if ($hasChanges) {
            $record->save();
            // return redirect()->route('/normalcrud')->with('success', 'Updated successfully!');
            // return view(['status'=>"Updated Successfully"]);
            // return ['status'=>"Updated Successfully"];
            return redirect()->back()->with('success', 'Updated successfully!');
        }

        // return redirect()->route('/normalcrud')->with('info', 'No changes detected.');
            // return view(['status'=>"No Change detected"]);
        // return ['status'=>"No Change detected"];

    }

    public function updateLname(Request $request, $detailsID){
        $request->validate([
            'lname' => 'string|max:255'
        ]);

        $record = CrudOperationNormal::findOrFail($detailsID);

        $hasChanges = false;

        if ($request->filled('lname') && $request->input('lname') !== $record->lname) {
            $record->lname = $request->input('lname');
            $hasChanges = true;
        }
         else{
            // return redirect()->route('/normalcrud')->with('failed', 'Same Last name');
            return redirect()->back()->with('failed', 'Same last name');
        }

        if ($hasChanges) {
            $record->save();
            // return redirect()->route('/normalcrud')->with('success', 'Updated successfully!');
            // return view(['status'=>"Updated Successfully"]);
            return redirect()->back()->with('success', 'Updated successfully!');
        }
        // return redirect()->route('/normalcrud')->with('info', 'No changes detected.');
            // return view(['status'=>"No Change detected"]);
            return redirect()->back()->with('info', 'No changes detected.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $crudOperationNormal = CrudOperationNormal::findOrFail($id);

        $crudOperationNormal->delete();
        return redirect('/normalcrud')->with('status', 'Deleted Successfully');
    }
}
