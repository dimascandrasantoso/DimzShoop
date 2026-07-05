<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::with('user');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
            });
        }

        $testimonials = $query->latest()->paginate(10);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function reply(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $testimonial->update(['reply' => $request->reply]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Balasan testimoni berhasil dikirim.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
