<?php

namespace App\Http\Controllers;

use App\Http\Requests\CropRequest;
use App\Models\Crop;
use App\Models\SoilTest;
use App\Services\CropService;
use App\Services\SoilTestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CropController extends Controller
{
    public function __construct(
        private CropService $cropService,
        private SoilTestService $soilTestService
    ) {}

    public function index()
    {
        $userId = (string) Auth::id();
        $crops = Crop::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->with('soilTest')
            ->get();

        return view('crops.index', compact('crops'));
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
                return $test;
            });

        $cropNames = $this->cropService->getAllCropNames();

        return view('crops.create', compact('soilTests', 'cropNames'));
    }

    public function store(CropRequest $request)
    {
        $userId = (string) Auth::id();
        $data = $request->validated();

        $soilTest = SoilTest::where('_id', $data['soil_test_id'])
            ->where('user_id', $userId)
            ->firstOrFail();

        $crop = Crop::create([
            'user_id'         => $userId,
            'soil_test_id'    => $data['soil_test_id'],
            'crop_name'       => $data['crop_name'],
            'crop_type'       => $data['crop_type'],
            'field_area'      => $data['field_area'],
            'planting_date'   => $data['planting_date'],
            'expected_harvest'=> $data['expected_harvest'],
            'growth_stage'    => $data['growth_stage'],
            'status'          => $data['status'] ?? 'active',
        ]);

        return redirect()->route('crops.show', $crop->_id)
            ->with('success', 'Crop added successfully!');
    }

    public function show(string $id)
    {
        $crop = Crop::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->with('soilTest')
            ->firstOrFail();

        $nutrientRequirements = $this->cropService->getCropNutrientRequirements($crop->crop_name);

        return view('crops.show', compact('crop', 'nutrientRequirements'));
    }

    public function edit(string $id)
    {
        $userId = (string) Auth::id();
        $crop = Crop::where('_id', $id)->where('user_id', $userId)->firstOrFail();
        $soilTests = SoilTest::where('user_id', $userId)->get()->map(function ($test) {
            $analysis = $this->soilTestService->analyzeSoilHealth($test);
            $test->health_grade = $analysis['grade'];
            return $test;
        });
        $cropNames = $this->cropService->getAllCropNames();

        return view('crops.edit', compact('crop', 'soilTests', 'cropNames'));
    }

    public function update(CropRequest $request, string $id)
    {
        $userId = (string) Auth::id();
        $crop = Crop::where('_id', $id)->where('user_id', $userId)->firstOrFail();
        $data = $request->validated();

        SoilTest::where('_id', $data['soil_test_id'])->where('user_id', $userId)->firstOrFail();

        $crop->update([
            'crop_name'       => $data['crop_name'],
            'crop_type'       => $data['crop_type'],
            'field_area'      => $data['field_area'],
            'planting_date'   => $data['planting_date'],
            'expected_harvest'=> $data['expected_harvest'],
            'growth_stage'    => $data['growth_stage'],
            'soil_test_id'    => $data['soil_test_id'],
            'status'          => $data['status'] ?? $crop->status,
        ]);

        return redirect()->route('crops.show', $crop->_id)
            ->with('success', 'Crop updated successfully!');
    }

    public function destroy(string $id)
    {
        $crop = Crop::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        $crop->delete();

        return redirect()->route('crops.index')->with('success', 'Crop deleted.');
    }
}
