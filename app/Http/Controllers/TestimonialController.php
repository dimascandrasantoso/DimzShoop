<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Models\JokiOrder;
use App\Models\TopupOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::approved()->latest()->get();
        return response()->json($testimonials);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:500',
        ]);

        $user = Auth::user();

        $hasJokiOrder = JokiOrder::where('user_id', $user->id)->exists();
        $hasTopupOrder = TopupOrder::where('user_id', $user->id)->exists();

        if (!$hasJokiOrder && !$hasTopupOrder) {
            return back()->with('error', 'Anda harus melakukan minimal 1 pemesanan sebelum dapat mengirim testimoni.');
        }

        Testimonial::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'service' => $request->service,
            'rating' => $request->rating,
            'message' => $request->message,
        ]);

        return back()->with('success-testimonial', 'Testimoni berhasil dikirim dan akan ditampilkan.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
