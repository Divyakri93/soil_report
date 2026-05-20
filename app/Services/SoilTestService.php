<?php

namespace App\Services;

use App\Models\SoilTest;

class SoilTestService
{
    public function analyzeSoilHealth(SoilTest $soilTest): array
    {
        $score = 0;
        $deficiencies = [];

        // pH scoring (0-25)
        $ph = $soilTest->ph_level;
        if ($ph >= 6.0 && $ph <= 7.0) {
            $score += 25;
        } elseif (($ph >= 5.5 && $ph < 6.0) || ($ph > 7.0 && $ph <= 7.5)) {
            $score += 15;
        } else {
            $score += 5;
            $deficiencies[] = ['nutrient' => 'pH', 'severity' => 'high', 'value' => $ph, 'optimal' => '6.0-7.0'];
        }

        // Nitrogen scoring (0-25)
        $n = $soilTest->nitrogen;
        if ($n > 280) {
            $score += 25;
        } elseif ($n >= 140) {
            $score += 15;
            $deficiencies[] = ['nutrient' => 'Nitrogen', 'severity' => 'medium', 'value' => $n, 'optimal' => '>280 kg/ha'];
        } else {
            $score += 5;
            $deficiencies[] = ['nutrient' => 'Nitrogen', 'severity' => 'high', 'value' => $n, 'optimal' => '>280 kg/ha'];
        }

        // Phosphorus scoring (0-25)
        $p = $soilTest->phosphorus;
        if ($p > 56) {
            $score += 25;
        } elseif ($p >= 28) {
            $score += 15;
            $deficiencies[] = ['nutrient' => 'Phosphorus', 'severity' => 'medium', 'value' => $p, 'optimal' => '>56 kg/ha'];
        } else {
            $score += 5;
            $deficiencies[] = ['nutrient' => 'Phosphorus', 'severity' => 'high', 'value' => $p, 'optimal' => '>56 kg/ha'];
        }

        // Potassium scoring (0-25)
        $k = $soilTest->potassium;
        if ($k > 336) {
            $score += 25;
        } elseif ($k >= 168) {
            $score += 15;
            $deficiencies[] = ['nutrient' => 'Potassium', 'severity' => 'medium', 'value' => $k, 'optimal' => '>336 kg/ha'];
        } else {
            $score += 5;
            $deficiencies[] = ['nutrient' => 'Potassium', 'severity' => 'high', 'value' => $k, 'optimal' => '>336 kg/ha'];
        }

        if ($score >= 80) {
            $grade = 'A';
            $interpretation = 'Excellent soil health. Optimal conditions for crop growth.';
        } elseif ($score >= 60) {
            $grade = 'B';
            $interpretation = 'Good soil health. Minor improvements recommended.';
        } elseif ($score >= 40) {
            $grade = 'C';
            $interpretation = 'Fair soil health. Significant nutrient management needed.';
        } else {
            $grade = 'D';
            $interpretation = 'Poor soil health. Immediate corrective action required.';
        }

        $recommendations = $this->buildRecommendationText($deficiencies, $ph);

        return [
            'score' => $score,
            'grade' => $grade,
            'interpretation' => $interpretation,
            'deficiencies' => $deficiencies,
            'recommendations' => $recommendations,
        ];
    }

    private function buildRecommendationText(array $deficiencies, float $ph): string
    {
        if (empty($deficiencies)) {
            return 'Soil is in excellent condition. Maintain current practices.';
        }

        $texts = [];
        foreach ($deficiencies as $d) {
            if ($d['nutrient'] === 'pH') {
                $texts[] = $ph < 6.0
                    ? 'Apply agricultural lime to raise pH to optimal range (6.0-7.0).'
                    : 'Apply sulfur or acidifying fertilizers to lower pH to optimal range.';
            } elseif ($d['nutrient'] === 'Nitrogen') {
                $texts[] = 'Apply nitrogen-rich fertilizers (Urea, DAP) or organic alternatives (Vermicompost, Neem Cake).';
            } elseif ($d['nutrient'] === 'Phosphorus') {
                $texts[] = 'Apply phosphorus fertilizers (DAP, SSP) or bio-fertilizers (PSB).';
            } elseif ($d['nutrient'] === 'Potassium') {
                $texts[] = 'Apply potassium fertilizers (MOP, SOP) or Potash Mobilizing Bacteria.';
            }
        }

        return implode(' ', $texts);
    }
}
