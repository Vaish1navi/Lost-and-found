<?php

namespace App\Repositories;

use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReportSearchRepository
{
    public function lost(Request $request, ?int $userId = null): LengthAwarePaginator
    {
        return $this->applyFilters(LostItem::query()->with(['category', 'user']), $request, $userId)
            ->latest()
            ->paginate((int) $request->integer('per_page', 12))
            ->withQueryString();
    }

    public function found(Request $request, ?int $userId = null): LengthAwarePaginator
    {
        return $this->applyFilters(FoundItem::query()->with(['category', 'user']), $request, $userId)
            ->latest()
            ->paginate((int) $request->integer('per_page', 12))
            ->withQueryString();
    }

    private function applyFilters(Builder $query, Request $request, ?int $userId): Builder
    {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($request->filled('q')) {
            $search = (string) $request->query('q');
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location_name', 'like', "%{$search}%")
                    ->orWhere('ocr_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        return $query;
    }
}
