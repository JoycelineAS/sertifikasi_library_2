<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

/**
 * Controller for managing Member resources.
 */
class MemberController extends Controller
{
    /**
     * Display a listing of the members.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new member.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created member in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'member_id' => 'required|string|max:255|unique:members',
            'email' => 'required|email|max:255|unique:members',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Member added successfully!');
    }

    /**
     * Display the specified member with their loan history.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\View\View
     */
    public function show(Member $member)
    {
        $loans = $member->loans()->with('book')->orderBy('loan_date', 'desc')->get();
        return view('members.show', compact('member', 'loans'));
    }

    /**
     * Show the form for editing the specified member.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\View\View
     */
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'member_id' => 'required|string|max:255|unique:members,member_id,' . $member->id,
            'email' => 'required|email|max:255|unique:members,email,' . $member->id,
        ]);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    /**
     * Remove the specified member from storage (Soft Delete).
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully!');
    }

    /**
     * Display a listing of the soft-deleted members.
     *
     * @return \Illuminate\View\View
     */
    public function trash()
    {
        $members = Member::onlyTrashed()->get();
        return view('members.trash', compact('members'));
    }

    /**
     * Restore the specified soft-deleted member.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id)
    {
        $member = Member::onlyTrashed()->findOrFail($id);
        $member->restore();
        return redirect()->route('members.trash')->with('success', 'Member restored successfully!');
    }

    /**
     * Permanently remove the specified member from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete($id)
    {
        $member = Member::onlyTrashed()->findOrFail($id);
        $member->forceDelete();
        return redirect()->route('members.trash')->with('success', 'Member permanently deleted!');
    }
}
