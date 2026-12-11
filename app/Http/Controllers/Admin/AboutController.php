<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $abouts = About::latest()->get();
        return view('admin.about.index', compact('abouts'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('images/abouts'), $fileName);
            $validated['image'] = 'images/abouts/' . $fileName;
        }

        About::create($validated);

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'Data about berhasil ditambahkan.');
    }

    public function edit(About $about)
    {
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path($about->image))) {
                @unlink(public_path($about->image));
            }

            $fileName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('images/abouts'), $fileName);
            $validated['image'] = 'images/abouts/' . $fileName;
        }

        $about->update($validated);

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'Data about berhasil diperbarui.');
    }

    public function destroy(About $about)
    {
        if ($about->image && file_exists(public_path($about->image))) {
            @unlink(public_path($about->image));
        }

        $about->delete();

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'Data about berhasil dihapus.');
    }
}