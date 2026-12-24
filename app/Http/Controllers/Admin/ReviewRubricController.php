<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProposalReview;
use App\Models\ReviewRubricCriterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewRubricController extends Controller
{
    public function index(Request $request): View
    {
        ReviewRubricCriterion::seedDefaultsIfEmpty();

        $activeStage = (string) $request->query('tahap', ProposalReview::STAGE_PROPOSAL);
        if (! array_key_exists($activeStage, ProposalReview::STAGES)) {
            $activeStage = ProposalReview::STAGE_PROPOSAL;
        }

        $activeType = (string) $request->query('jenis', 'penelitian');
        if (! array_key_exists($activeType, ReviewRubricCriterion::TYPES)) {
            $activeType = 'penelitian';
        }

        $criteria = array_values(ReviewRubricCriterion::activeRubric($activeStage, $activeType));
        $summaries = ReviewRubricCriterion::packageSummaries();
        $stages = ProposalReview::STAGES;
        $types = ReviewRubricCriterion::TYPES;

        return view('admin.settings.rubrics', compact(
            'activeStage',
            'activeType',
            'criteria',
            'summaries',
            'stages',
            'types'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahap' => ['required', Rule::in(array_keys(ProposalReview::STAGES))],
            'jenis' => ['required', Rule::in(array_keys(ReviewRubricCriterion::TYPES))],
            'criteria' => ['required', 'array', 'min:1', 'max:15'],
            'criteria.*.nama' => ['required', 'string', 'min:3', 'max:160'],
            'criteria.*.bobot' => ['required', 'integer', 'min:1', 'max:100'],
            'criteria.*.desc' => ['nullable', 'string', 'max:1000'],
        ], [
            'criteria.required' => 'Minimal harus ada 1 kriteria penilaian.',
            'criteria.min' => 'Minimal harus ada 1 kriteria penilaian.',
            'criteria.max' => 'Maksimal 15 kriteria dalam satu paket rubrik.',
            'criteria.*.nama.required' => 'Nama kriteria wajib diisi.',
            'criteria.*.nama.min' => 'Nama kriteria minimal 3 karakter.',
            'criteria.*.nama.max' => 'Nama kriteria maksimal 160 karakter.',
            'criteria.*.bobot.required' => 'Bobot persentase kriteria wajib diisi.',
            'criteria.*.bobot.integer' => 'Bobot kriteria harus berupa bilangan bulat.',
            'criteria.*.bobot.min' => 'Bobot setiap kriteria minimal 1%.',
            'criteria.*.bobot.max' => 'Bobot setiap kriteria maksimal 100%.',
        ]);

        ReviewRubricCriterion::replacePackage(
            $validated['tahap'],
            $validated['jenis'],
            $validated['criteria']
        );

        $stageLabel = ProposalReview::STAGES[$validated['tahap']];
        $typeLabel = ReviewRubricCriterion::TYPES[$validated['jenis']];

        return redirect()
            ->route('admin.settings.rubrics.index', [
                'tahap' => $validated['tahap'],
                'jenis' => $validated['jenis'],
            ])
            ->with('success', "Rubrik penilaian tahap {$stageLabel} ({$typeLabel}) berhasil diperbarui.");
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahap' => ['required', Rule::in(array_keys(ProposalReview::STAGES))],
            'jenis' => ['required', Rule::in(array_keys(ReviewRubricCriterion::TYPES))],
        ]);

        ReviewRubricCriterion::resetToDefaults($validated['tahap'], $validated['jenis']);

        $stageLabel = ProposalReview::STAGES[$validated['tahap']];
        $typeLabel = ReviewRubricCriterion::TYPES[$validated['jenis']];

        return redirect()
            ->route('admin.settings.rubrics.index', [
                'tahap' => $validated['tahap'],
                'jenis' => $validated['jenis'],
            ])
            ->with('success', "Rubrik penilaian tahap {$stageLabel} ({$typeLabel}) telah dikembalikan ke standar baku P3M PKTJ.");
    }
}
