<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $items = $client->teamMembers()->paginate(10);

        return view('client.team_members.index', compact('items'));
    }

    public function create()
    {
        return view('client.team_members.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();

        $v = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            // don't validate checkbox as boolean; handle presence explicitly
            'active' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $v['image'] = $request->file('image')->store('team_members/' . $client->id, 'public');
        }

        $v['client_id'] = $client->id;
        // HTML checkboxes send 'on' or are absent; set active by presence
        $v['active'] = $request->has('active');

        $client->teamMembers()->create($v);

        return redirect()->route('client.team_members.index')->with('success', 'Team member added.');
    }

    public function edit(TeamMember $team_member)
    {
        $client = Auth::guard('client')->user();
        if ($team_member->client_id !== $client->id) {
            return redirect()->route('client.team_members.index')->with('error', 'Unauthorized.');
        }
        return view('client.team_members.edit', ['member' => $team_member]);
    }

    public function update(Request $request, TeamMember $team_member)
    {
        $client = Auth::guard('client')->user();
        if ($team_member->client_id !== $client->id) {
            return redirect()->route('client.team_members.index')->with('error', 'Unauthorized.');
        }

        $v = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'active' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            if ($team_member->image) {
                Storage::disk('public')->delete($team_member->image);
            }
            $v['image'] = $request->file('image')->store('team_members/' . $client->id, 'public');
        }

        $v['active'] = $request->has('active');

        $team_member->update($v);

        return redirect()->route('client.team_members.index')->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $team_member)
    {
        $client = Auth::guard('client')->user();
        if ($team_member->client_id !== $client->id) {
            return redirect()->route('client.team_members.index')->with('error', 'Unauthorized.');
        }

        if ($team_member->image) {
            Storage::disk('public')->delete($team_member->image);
        }
        $team_member->delete();

        return redirect()->route('client.team_members.index')->with('success', 'Team member removed.');
    }
}
