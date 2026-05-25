<?php

namespace App\Services;

use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\Notification;
use App\Events\ReportMatched;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SmartMatchService
{
    /**
     * @return array<int, string>
     */
    public function vectorize(string $title, ?string $description, ?string $location): array
    {
        return $this->keywords($title.' '.$description.' '.$location)->values()->all();
    }

    public function notifyForLostItem(LostItem $lostItem): Collection
    {
        $matches = FoundItem::query()
            ->with('user')
            ->where('status', 'open')
            ->where('category_id', $lostItem->category_id)
            ->where('user_id', '!=', $lostItem->user_id)
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn (FoundItem $foundItem) => [
                'item' => $foundItem,
                'score' => $this->score(
                    $lostItem->title,
                    $lostItem->description,
                    $lostItem->location_name,
                    $foundItem->title,
                    $foundItem->description,
                    $foundItem->location_name
                ),
            ])
            ->filter(fn (array $match) => $match['score'] >= (int) config('findit.matching.minimum_score', 45))
            ->sortByDesc('score')
            ->values();

        foreach ($matches as $match) {
            $foundItem = $match['item'];

            $this->createMatchNotification(
                $lostItem->user_id,
                'Possible match found',
                "A found report may match your lost item: {$foundItem->title}.",
                $match['score'],
                route('found-items.show', $foundItem)
            );

            $this->createMatchNotification(
                $foundItem->user_id,
                'Possible owner found',
                "A lost report may match the item you found: {$lostItem->title}.",
                $match['score'],
                route('lost-items.show', $lostItem)
            );
        }

        return $matches;
    }

    public function notifyForFoundItem(FoundItem $foundItem): Collection
    {
        $matches = LostItem::query()
            ->with('user')
            ->where('status', 'open')
            ->where('category_id', $foundItem->category_id)
            ->where('user_id', '!=', $foundItem->user_id)
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn (LostItem $lostItem) => [
                'item' => $lostItem,
                'score' => $this->score(
                    $lostItem->title,
                    $lostItem->description,
                    $lostItem->location_name,
                    $foundItem->title,
                    $foundItem->description,
                    $foundItem->location_name
                ),
            ])
            ->filter(fn (array $match) => $match['score'] >= (int) config('findit.matching.minimum_score', 45))
            ->sortByDesc('score')
            ->values();

        foreach ($matches as $match) {
            $lostItem = $match['item'];

            $this->createMatchNotification(
                $foundItem->user_id,
                'Possible owner found',
                "A lost report may match the item you found: {$lostItem->title}.",
                $match['score'],
                route('lost-items.show', $lostItem)
            );

            $this->createMatchNotification(
                $lostItem->user_id,
                'Possible match found',
                "A found report may match your lost item: {$foundItem->title}.",
                $match['score'],
                route('found-items.show', $foundItem)
            );
        }

        return $matches;
    }

    private function score(?string $lostTitle, ?string $lostDescription, ?string $lostLocation, ?string $foundTitle, ?string $foundDescription, ?string $foundLocation): int
    {
        $lostWords = $this->keywords($lostTitle.' '.$lostDescription);
        $foundWords = $this->keywords($foundTitle.' '.$foundDescription);
        $sharedWords = $lostWords->intersect($foundWords)->count();

        $score = min(55, $sharedWords * 12);

        if ($lostLocation && $foundLocation && (Str::of($lostLocation)->lower()->contains(Str::of($foundLocation)->lower()) || Str::of($foundLocation)->lower()->contains(Str::of($lostLocation)->lower()))) {
            $score += 25;
        }

        if (Str::of((string) $lostTitle)->lower()->contains(Str::of((string) $foundTitle)->lower()) || Str::of((string) $foundTitle)->lower()->contains(Str::of((string) $lostTitle)->lower())) {
            $score += 20;
        }

        return min(100, $score);
    }

    private function keywords(string $text): Collection
    {
        return Str::of($text)
            ->lower()
            ->replaceMatches('/[^a-z0-9 ]+/', ' ')
            ->explode(' ')
            ->filter(fn (string $word) => strlen($word) >= 3)
            ->unique()
            ->values();
    }

    private function createMatchNotification(int $userId, string $title, string $message, int $score, string $url): void
    {
        Notification::query()->create([
            'user_id' => $userId,
            'type' => 'match_found',
            'data' => [
                'title' => $title,
                'message' => $message,
                'score' => $score,
                'url' => $url,
            ],
        ]);

        ReportMatched::dispatch($userId, $title, $message, $score, $url);
    }
}
