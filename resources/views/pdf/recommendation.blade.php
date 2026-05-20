<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Fertilizer Recommendation Report</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
.header { background: #1B4332; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
.logo { font-size: 18px; font-weight: bold; }
.header-right { text-align: right; font-size: 10px; opacity: 0.8; }
.content { padding: 20px; }
h2 { color: #1B4332; font-size: 14px; margin: 15px 0 8px; border-bottom: 2px solid #1B4332; padding-bottom: 4px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
th { background: #1B4332; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
tr:nth-child(even) td { background: #f9fafb; }
.badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; }
.badge-chemical { background: #dbeafe; color: #1d4ed8; }
.badge-organic { background: #dcfce7; color: #15803d; }
.badge-bio { background: #fef9c3; color: #854d0e; }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
.info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 4px; padding: 10px; }
.info-label { font-size: 9px; color: #6b7280; text-transform: uppercase; }
.info-value { font-size: 13px; font-weight: bold; color: #1B4332; }
.yield-banner { background: #16A34A; color: white; padding: 12px 20px; border-radius: 4px; margin-bottom: 15px; }
.total-row td { font-weight: bold; background: #f0fdf4; }
.footer { background: #1B4332; color: white; padding: 10px 20px; text-align: center; font-size: 9px; margin-top: 20px; }
.schedule-item { border-left: 3px solid #D97706; padding: 6px 10px; margin-bottom: 8px; background: #fffbeb; }
</style>
</head>
<body>
<div class="header">
    <div>
        <div class="logo">🌱 FertilizerIQ</div>
        <div style="font-size:10px;opacity:0.8;">Fertilizer Recommendation Report</div>
    </div>
    <div class="header-right">
        <div>Generated: {{ now()->format('d M Y H:i') }}</div>
        <div>Recommendation #{{ substr($recommendation->_id, -8) }}</div>
    </div>
</div>

<div class="content">
    <div class="info-grid">
        <div class="info-box">
            <div class="info-label">Farmer</div>
            <div class="info-value">{{ $recommendation->user?->name ?? auth()->user()->name }}</div>
            <div style="font-size:10px;color:#6b7280;">{{ $recommendation->user?->location ?? '' }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">Crop</div>
            <div class="info-value">{{ $recommendation->crop?->crop_name ?? '—' }}</div>
            <div style="font-size:10px;color:#6b7280;">{{ $recommendation->crop?->field_area ?? '' }} acres | {{ $recommendation->crop?->growth_stage ?? '' }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">Field / Soil Test</div>
            <div class="info-value">{{ $recommendation->soilTest?->field_name ?? '—' }}</div>
            <div style="font-size:10px;color:#6b7280;">{{ $recommendation->soilTest?->location['address'] ?? '' }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">Planting Date</div>
            <div class="info-value">{{ $recommendation->crop?->planting_date?->format('d M Y') ?? '—' }}</div>
            <div style="font-size:10px;color:#6b7280;">Harvest: {{ $recommendation->crop?->expected_harvest?->format('d M Y') ?? '—' }}</div>
        </div>
    </div>

    <h2>Soil Test Summary</h2>
    <table>
        <tr><th>Parameter</th><th>Value</th><th>Status</th><th>Optimal Range</th></tr>
        <tr><td>pH Level</td><td>{{ $recommendation->soilTest?->ph_level }}</td><td>{{ $recommendation->soilTest?->ph_level >= 6 && $recommendation->soilTest?->ph_level <= 7 ? 'Optimal' : 'Needs Correction' }}</td><td>6.0 – 7.0</td></tr>
        <tr><td>Nitrogen (N)</td><td>{{ $recommendation->soilTest?->nitrogen }} kg/ha</td><td>{{ $recommendation->soilTest?->nitrogen > 280 ? 'High' : ($recommendation->soilTest?->nitrogen >= 140 ? 'Medium' : 'Low') }}</td><td>&gt; 280 kg/ha</td></tr>
        <tr><td>Phosphorus (P)</td><td>{{ $recommendation->soilTest?->phosphorus }} kg/ha</td><td>{{ $recommendation->soilTest?->phosphorus > 56 ? 'High' : ($recommendation->soilTest?->phosphorus >= 28 ? 'Medium' : 'Low') }}</td><td>&gt; 56 kg/ha</td></tr>
        <tr><td>Potassium (K)</td><td>{{ $recommendation->soilTest?->potassium }} kg/ha</td><td>{{ $recommendation->soilTest?->potassium > 336 ? 'High' : ($recommendation->soilTest?->potassium >= 168 ? 'Medium' : 'Low') }}</td><td>&gt; 336 kg/ha</td></tr>
    </table>

    <div class="yield-banner">
        <strong>Estimated Yield Improvement: +{{ $recommendation->yield_improvement_estimate }}%</strong> &nbsp;|&nbsp;
        Sustainability Score: {{ $recommendation->sustainability_score }}/100
    </div>

    <h2>Fertilizer Recommendations</h2>
    <table>
        <tr><th>Fertilizer</th><th>Type</th><th>Nutrient</th><th>Quantity (kg)</th><th>Cost (₹)</th><th>Application Method</th></tr>
        @foreach($recommendation->fertilizers ?? [] as $f)
        <tr>
            <td>{{ $f['name'] }}</td>
            <td><span class="badge badge-{{ $f['type'] }}">{{ ucfirst($f['type']) }}</span></td>
            <td>{{ $f['nutrient'] }}</td>
            <td>{{ number_format($f['quantity_kg'], 2) }}</td>
            <td>₹{{ number_format($f['cost'], 0) }}</td>
            <td>{{ $f['application_method'] }}</td>
        </tr>
        @endforeach
        <tr class="total-row"><td colspan="3">Total Cost</td><td colspan="3">₹{{ number_format($recommendation->total_cost, 0) }}</td></tr>
    </table>

    <h2>Application Schedule</h2>
    @php
        $allSchedules = [];
        foreach($recommendation->fertilizers ?? [] as $f) {
            foreach($f['application_schedule'] ?? [] as $s) {
                $allSchedules[$s['stage']][] = ['name' => $f['name'], 'qty' => $s['quantity_kg'], 'timing' => $s['timing'], 'notes' => $s['notes']];
            }
        }
    @endphp
    @foreach(['Pre-Sowing', 'Top-Dressing 1', 'Top-Dressing 2'] as $stage)
    @if(isset($allSchedules[$stage]))
    <div class="schedule-item">
        <strong>{{ $stage }}</strong> — {{ $allSchedules[$stage][0]['timing'] }}<br>
        @foreach($allSchedules[$stage] as $item)
        {{ $item['name'] }}: {{ number_format($item['qty'], 2) }} kg &nbsp;
        @endforeach
        <br><span style="color:#6b7280;font-size:9px;">{{ $allSchedules[$stage][0]['notes'] }}</span>
    </div>
    @endif
    @endforeach

    @if($recommendation->weather_adjustment_notes)
    <h2>Weather Adjustments</h2>
    <p style="background:#eff6ff;padding:8px;border-radius:4px;">{{ $recommendation->weather_adjustment_notes }}</p>
    @endif
</div>

<div class="footer">
    Generated by FertilizerIQ — Sustainable Fertilizer Usage Optimizer | www.fertilizeriq.com
</div>
</body>
</html>
