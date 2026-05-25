<?php

namespace App\Http\Controllers;

use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportStatusController extends Controller
{
    public function markFoundClaimed(Request $request, FoundItem $foundItem): RedirectResponse
    {
        $this->ensureCanClose($request, $foundItem->user_id);

        $foundItem->forceFill(['status' => 'claimed'])->save();

        return back()->with('status', 'Found item marked as collected.');
    }

    public function markLostReturned(Request $request, LostItem $lostItem): RedirectResponse
    {
        $this->ensureCanClose($request, $lostItem->user_id);

        $lostItem->forceFill(['status' => 'returned'])->save();

        return back()->with('status', 'Lost item marked as returned.');
    }

    public function adminCloseLostItem(Request $request, LostItem $lostItem): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        abort_if($lostItem->status === 'returned', 422, 'This lost item is already closed.');

        $data = $request->validate([
            'found_location' => ['required', 'string', 'max:255'],
            'return_message' => ['required', 'string', 'max:1000'],
        ]);

        $lostItem->forceFill([
            'status' => 'returned',
            'found_location' => $data['found_location'],
            'return_message' => $data['return_message'],
            'returned_at' => now(),
        ])->save();

        Notification::query()->create([
            'user_id' => $lostItem->user_id,
            'type' => 'admin_updated',
            'data' => [
                'title' => 'Your lost item was found',
                'message' => $data['return_message'],
                'found_location' => $data['found_location'],
                'url' => route('lost-items.show', $lostItem),
            ],
        ]);

        return back()->with('status', 'Lost item request closed and the owner was notified.');
    }

    public function adminDeleteFoundItem(Request $request, FoundItem $foundItem): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $title = $foundItem->title;
        $foundItem->delete();

        return back()->with('status', "Found item report deleted: {$title}");
    }

    private function ensureCanClose(Request $request, int $ownerId): void
    {
        $user = $request->user();

        abort_unless($user && ($user->id === $ownerId || $user->isAdmin()), 403);
    }
}
