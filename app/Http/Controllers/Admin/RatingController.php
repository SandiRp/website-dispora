<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->filteredQuery($filters);

        $summary = $this->buildSummary($baseQuery);
        $ratings = (clone $baseQuery)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.ratings.index', compact('ratings', 'summary', 'filters'));
    }

    public function print(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->filteredQuery($filters);

        $summary = $this->buildSummary($baseQuery);
        $ratings = (clone $baseQuery)
            ->latest()
            ->get();

        return view('admin.ratings.print', compact('ratings', 'summary', 'filters'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return redirect()
            ->route('admin.ratings.index')
            ->with('success', 'Data rating masyarakat berhasil dihapus.');
    }

    /** @return array{rating: ?int, start_date: ?string, end_date: ?string, search: ?string} */
    private function extractFilters(Request $request): array
    {
        $validated = $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'rating' => isset($validated['rating']) ? (int) $validated['rating'] : null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'search' => isset($validated['search']) ? trim($validated['search']) : null,
        ];
    }

    /** @param array{rating: ?int, start_date: ?string, end_date: ?string, search: ?string} $filters */
    private function filteredQuery(array $filters): Builder
    {
        $query = Rating::query();

        if ($filters['rating'] !== null) {
            $query->where('rating', $filters['rating']);
        }

        if (! empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (! empty($filters['search'])) {
            $keyword = $filters['search'];
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('comment', 'like', '%' . $keyword . '%')
                    ->orWhere('page_url', 'like', '%' . $keyword . '%');
            });
        }

        return $query;
    }

    /** @return array{total: int, average: float, with_comment: int, distribution: array<int, array{count: int, percent: float}>} */
    private function buildSummary(Builder $baseQuery): array
    {
        $total = (clone $baseQuery)->count();
        $average = $total > 0 ? round((float) (clone $baseQuery)->avg('rating'), 2) : 0.0;
        $withComment = (clone $baseQuery)
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->count();

        $rawCounts = (clone $baseQuery)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->all();

        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($rawCounts[$star] ?? 0);
            $distribution[$star] = [
                'count' => $count,
                'percent' => $total > 0 ? round(($count / $total) * 100, 1) : 0.0,
            ];
        }

        return [
            'total' => $total,
            'average' => $average,
            'with_comment' => $withComment,
            'distribution' => $distribution,
        ];
    }
}
