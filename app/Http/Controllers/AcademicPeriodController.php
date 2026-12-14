<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AcademicPeriodController extends Controller
{
    public function index()
    {
        Gate::authorize('academics.manage');

        return view('periods.index', [
            'periods' => AcademicPeriod::withCount('classes')->orderByDesc('academic_year')->orderBy('term')->get(),
        ]);
    }

    public function create()
    {
        Gate::authorize('academics.manage');

        return view('periods.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('academics.manage');

        $data = $this->validated($request);
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($data, $isActive) {
            if ($isActive) {
                AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
            }

            AcademicPeriod::create([
                'academic_year' => $data['academic_year'],
                'term' => $data['term'],
                'starts_on' => $data['starts_on'],
                'ends_on' => $data['ends_on'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('periods.index')->with('status', 'Periode akademik dibuat.');
    }

    public function edit(AcademicPeriod $period)
    {
        Gate::authorize('academics.manage');

        return view('periods.edit', ['period' => $period]);
    }

    public function update(Request $request, AcademicPeriod $period)
    {
        Gate::authorize('academics.manage');

        $data = $this->validated($request, $period);
        $isActive = $request->boolean('is_active');

        if ($period->is_active && ! $isActive) {
            return back()->withErrors(['is_active' => 'Aktifkan periode lain terlebih dahulu sebelum menonaktifkan periode ini.'])->withInput();
        }

        DB::transaction(function () use ($period, $data, $isActive) {
            if ($isActive) {
                AcademicPeriod::where('is_active', true)->where('id', '!=', $period->id)->update(['is_active' => false]);
            }

            $period->update([
                'academic_year' => $data['academic_year'],
                'term' => $data['term'],
                'starts_on' => $data['starts_on'],
                'ends_on' => $data['ends_on'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('periods.index')->with('status', 'Periode akademik diperbarui.');
    }

    public function activate(AcademicPeriod $period)
    {
        Gate::authorize('academics.manage');

        DB::transaction(function () use ($period) {
            AcademicPeriod::where('is_active', true)->where('id', '!=', $period->id)->update(['is_active' => false]);
            $period->update(['is_active' => true]);
        });

        return redirect()->route('periods.index')->with('status', 'Periode aktif diperbarui.');
    }

    public function destroy(AcademicPeriod $period)
    {
        Gate::authorize('academics.manage');

        if ($period->is_active) {
            return redirect()->route('periods.index')->withErrors(['period' => 'Periode aktif tidak dapat dihapus.']);
        }

        if ($period->classes()->exists()) {
            return redirect()->route('periods.index')->withErrors(['period' => 'Periode tidak dapat dihapus karena sudah dipakai kelas.']);
        }

        $period->delete();

        return redirect()->route('periods.index')->with('status', 'Periode akademik dihapus.');
    }

    private function validated(Request $request, ?AcademicPeriod $period = null): array
    {
        $uniqueYear = Rule::unique('academic_periods', 'academic_year')
            ->where(fn ($query) => $query->where('term', $request->input('term')));

        if ($period) {
            $uniqueYear->ignore($period->id);
        }

        return $request->validate([
            'academic_year' => ['required', 'string', 'max:9', 'regex:/^\d{4}\/\d{4}$/', $uniqueYear],
            'term' => ['required', 'in:ganjil,genap'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
