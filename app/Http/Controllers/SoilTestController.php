<?php

namespace App\Http\Controllers;

use App\Http\Requests\SoilTestRequest;
use App\Models\SoilTest;
use App\Services\NotificationService;
use App\Services\SoilTestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoilTestController extends Controller
{
    public function __construct(
        private SoilTestService $soilTestService,
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $userId = (string) Auth::id();
        $query = SoilTest::where('user_id', $userId)->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->where('field_name', 'like', '%' . $request->search . '%');
        }

        $soilTests = $query->get()->map(function ($test) {
            $analysis = $this->soilTestService->analyzeSoilHealth($test);
            $test->health_grade = $analysis['grade'];
            $test->health_score = $analysis['score'];
            return $test;
        });

        if ($request->filled('grade')) {
            $soilTests = $soilTests->filter(fn($t) => $t->health_grade === $request->grade)->values();
        }

        return view('soil.index', compact('soilTests'));
    }

    public function create()
    {
        return view('soil.create');
    }

    public function store(SoilTestRequest $request)
    {
        $userId = (string) Auth::id();
        $data = $request->validated();

        $soilTest = SoilTest::create([
            'user_id'          => $userId,
            'field_name'       => $data['field_name'],
            'location'         => [
                'lat'     => $data['lat'] ?? null,
                'lng'     => $data['lng'] ?? null,
                'address' => $data['location_address'] ?? '',
            ],
            'ph_level'         => $data['ph_level'],
            'nitrogen'         => $data['nitrogen'],
            'phosphorus'       => $data['phosphorus'],
            'potassium'        => $data['potassium'],
            'organic_matter'   => $data['organic_matter'] ?? null,
            'moisture_content' => $data['moisture_content'] ?? null,
            'test_date'        => $data['test_date'],
            'notes'            => $data['notes'] ?? '',
        ]);

        $analysis = $this->soilTestService->analyzeSoilHealth($soilTest);

        if ($analysis['grade'] === 'D') {
            $this->notificationService->createNotification(
                $userId,
                'alert',
                '⚠️ Critical: Poor Soil Health Detected',
                "⚠️ Critical: {$soilTest->field_name} has poor soil health. Take action now.",
                ['soil_test_id' => (string) $soilTest->_id]
            );
        }

        return redirect()->route('soil.show', $soilTest->_id)
            ->with('success', 'Soil test recorded successfully!');
    }

    public function show(string $id)
    {
        $soilTest = SoilTest::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        $analysis = $this->soilTestService->analyzeSoilHealth($soilTest);
        $recommendations = $soilTest->recommendations()->with('crop')->orderBy('created_at', 'desc')->get();

        return view('soil.show', compact('soilTest', 'analysis', 'recommendations'));
    }

    public function edit(string $id)
    {
        $soilTest = SoilTest::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        return view('soil.edit', compact('soilTest'));
    }

    public function update(SoilTestRequest $request, string $id)
    {
        $soilTest = SoilTest::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        $data = $request->validated();

        $soilTest->update([
            'field_name'       => $data['field_name'],
            'location'         => [
                'lat'     => $data['lat'] ?? null,
                'lng'     => $data['lng'] ?? null,
                'address' => $data['location_address'] ?? '',
            ],
            'ph_level'         => $data['ph_level'],
            'nitrogen'         => $data['nitrogen'],
            'phosphorus'       => $data['phosphorus'],
            'potassium'        => $data['potassium'],
            'organic_matter'   => $data['organic_matter'] ?? null,
            'moisture_content' => $data['moisture_content'] ?? null,
            'test_date'        => $data['test_date'],
            'notes'            => $data['notes'] ?? '',
        ]);

        return redirect()->route('soil.show', $soilTest->_id)
            ->with('success', 'Soil test updated successfully!');
    }

    public function destroy(string $id)
    {
        $soilTest = SoilTest::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        $soilTest->delete();

        return redirect()->route('soil.index')->with('success', 'Soil test deleted.');
    }
}
