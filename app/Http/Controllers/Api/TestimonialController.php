<?php

namespace App\Http\Controllers\Api;

use App\Models\Testimonial;
use App\Models\JokiOrder;
use App\Models\TopupOrder;
use App\Http\Resources\TestimonialResource;
use App\Http\Requests\Api\StoreTestimonialRequest;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::approved()->latest()->get();

        return $this->success(TestimonialResource::collection($testimonials), 'Daftar testimoni');
    }

    public function store(StoreTestimonialRequest $request)
    {
        $user = Auth::user();

        $hasJokiOrder = JokiOrder::where('user_id', $user->id)->exists();
        $hasTopupOrder = TopupOrder::where('user_id', $user->id)->exists();

        if (!$hasJokiOrder && !$hasTopupOrder) {
            return $this->error('Anda harus melakukan minimal 1 pemesanan sebelum dapat mengirim testimoni.', 403);
        }

        $testimonial = Testimonial::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'service' => $request->service,
            'rating' => $request->rating,
            'message' => $request->message,
        ]);

        return $this->success(new TestimonialResource($testimonial), 'Testimoni berhasil dikirim', 201);
    }
}
