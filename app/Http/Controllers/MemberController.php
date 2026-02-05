<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;


class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = \App\Models\Member::orderBy('name')->paginate(5);

        return view('members.index', compact('members'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:members,email',
        'phone' => 'required|string|max:50',
        'address' => 'required|string',
        'join_date' => 'required|date',
    ]);

    // auto generate: MB0001, MB0002, dst
    $lastMember = \App\Models\Member::orderBy('id', 'desc')->first();
    $nextNumber = $lastMember ? $lastMember->id + 1 : 1;
    $validated['member_code'] = 'MB' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    \App\Models\Member::create($validated);

    return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $member = Member::findOrFail($id);
    return view('members.show', compact('member'));
}

public function edit(string $id)
{
    $member = Member::findOrFail($id);
    return view('members.edit', compact('member'));
}

public function update(Request $request, string $id)
{
    $member = Member::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:members,email,' . $member->id,
        'phone' => 'required|string|max:50',
        'address' => 'required|string',
        'join_date' => 'required|date',
    ]);

    $member->update($validated);

    return redirect()->route('members.index')
        ->with('success', 'Member berhasil diupdate!');
}

public function destroy(string $id)
{
    $member = Member::findOrFail($id);
    $member->delete();

    return redirect()->route('members.index')
        ->with('success', 'Member berhasil dihapus!');
}

}
