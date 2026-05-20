<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Recommendation;
use App\Models\SoilTest;
use App\Services\RecommendationService;
use App\Services\SoilTestService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function __construct(
        private RecommendationService $recommendationService,
        private SoilTestService $soilTestService
    ) {}

    public function index()
    {
        $userId = (string) Auth::id();
        $recommendations = Recommendation::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->with(['crop', 'soilTest'])
            ->get();

        return view('recommendations.index', compact('recommendations'));
    }

    public function create()
    {
        $userId = (string) Auth::id();

        $soilTests = SoilTest::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($test) {
                $analysis = $this->soilTestService->analyzeSoilHealth($test);
                $test->health_grade = $analysis['grade'];
                $test->health_score = $analysis['score'];
                return $test;
            });

        $crops = Crop::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->with('soilTest')
            ->get();

        return view('recommendations.create', compact('soilTests', 'crops'));
    }

    public function generate(Request $request)
    {
        $userId = (string) Auth::id();

        $request->validate([
            'soil_test_id' => 'required|string',
            'crop_id'      => 'required|string',
        ]);

        SoilTest::where('_id', $request->soil_test_id)->where('user_id', $userId)->firstOrFail();
        Crop::where('_id', $request->crop_id)->where('user_id', $userId)->firstOrFail();

        $recommendation = $this->recommendationService->generateRecommendation(
            $request->soil_test_id,
            $request->crop_id
        );

        return redirect()->route('recommendations.show', $recommendation->_id)
            ->with('success', 'Recommendation generated successfully!');
    }

    public function show(string $id)
    {
        $recommendation = Recommendation::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->with(['crop', 'soilTest'])
            ->firstOrFail();

        return view('recommendations.show', compact('recommendation'));
    }

    public function pdf(string $id)
    {
        $recommendation = Recommendation::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->with(['crop', 'soilTest', 'user'])
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.recommendation', compact('recommendation'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("recommendation-{$id}.pdf");
    }
}
