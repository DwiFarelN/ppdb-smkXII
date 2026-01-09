<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(20);
        return view('admin.pengumuman.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'date' => 'nullable|date',
            'published' => 'sometimes|boolean',
        ]);
        $data['published'] = $request->has('published') ? (bool) $request->input('published') : true;
        $data['created_by'] = Auth::id();

        Announcement::create($data);
        return redirect()->route('admin.pengumuman.index')->with('success','Pengumuman dibuat');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.pengumuman.edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'date' => 'nullable|date',
            'published' => 'sometimes|boolean',
        ]);
        $data['published'] = $request->has('published') ? (bool) $request->input('published') : false;
        $announcement->update($data);
        return redirect()->route('admin.pengumuman.index')->with('success','Pengumuman diperbarui');
    }

    public function destroy($id)
    {
        $a = Announcement::findOrFail($id);
        $a->delete();
        return back()->with('success','Pengumuman dihapus');
    }
}
