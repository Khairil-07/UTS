<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class DaftarController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::all();
        return view('campaign.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaign.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_donation' => 'required|integer|min:0',
            'collected_donation' => 'nullable|integer|min:0',
            'deadline' => 'required|date',
        ]);

        Campaign::create($data);

        return redirect()->route('jelajah')->with('success', 'Data berhasil di tambah.');
    }

    public function show(Campaign $campaign)
    {
        return view('campaign.show', compact('campaign'));
    }

    public function edit(Campaign $campaign)
    {
        return view('campaign.update', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_donation' => 'required|integer|min:0',
            'collected_donation' => 'nullable|integer|min:0|lte:target_donation',
            'deadline' => 'required|date',
            
        ],[
            'collected_donation.lte' => 'Jumlah dana terkumpul tidak boleh lebih dari target donasi!',
        ]);

        $campaign->update($data);

        return redirect()->route('jelajah')->with('success', 'Campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('jelajah')->with('success', 'Data berhasil di hapus.');
    }
}