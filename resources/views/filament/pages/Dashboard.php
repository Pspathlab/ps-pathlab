<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\AdminAnnouncement;
use App\Models\AdminAnnouncementReply;
use Illuminate\Support\Facades\Auth;


class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.dashboard';
    
    public $announcements;

    public static function getWidgets(): array
    {
        return [];
    }
    public $formData = [
	    'reply' => [],
	];

	public function mount()
    {
        $this->loadAnnouncements();
    }

    public function loadAnnouncements()
    {
        $roleIds = auth()->user()->roles->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $this->announcements = AdminAnnouncement::where('display_announcement', 1)
            ->where(function ($query) use ($roleIds) {
                $query->whereNull('visible_roles');
                foreach ($roleIds as $roleId) {
                    $query->orWhereRaw("JSON_CONTAINS(visible_roles, '\"$roleId\"')");
                }
            })
            ->with(['replies.user'])
            ->latest()
            ->get();
    }
	public function getAnnouncements()
	{
	    $roleIds = auth()->user()->roles->pluck('id')->map(fn($id) => (string) $id)->toArray();

        return AdminAnnouncement::where('display_announcement', 1)
            ->where(function ($query) use ($roleIds) {
                $query->whereNull('visible_roles');
                foreach ($roleIds as $roleId) {
                    $query->orWhereRaw("JSON_CONTAINS(visible_roles, '\"$roleId\"')");
                }
            })
            ->with(['replies.user', 'replies.replies.user'])
            ->latest()
            ->get();
	}

	public function submitReply(int $announcementId, ?int $parentId = null)
{
    $key = $parentId ? "child_reply.$parentId" : "reply.$announcementId";

    $this->validate([
        "formData.$key" => 'required|string|max:2000',
    ]);

    $newReply = AdminAnnouncementReply::create([
        'announcement_id' => $announcementId,
        'user_id'         => auth()->id(),
        'reply'           => $this->formData[$key],
        'parent_id'       => $parentId,
    ])->load('user');

    unset($this->formData[$key]);

    foreach ($this->announcements as $announcement) {
        if ($announcement->id == $announcementId) {
            if ($parentId) {
                $parent = $announcement->replies->firstWhere('id', $parentId);
                if ($parent) {
                    if (! $parent->replies) {
                        $parent->setRelation('replies', collect());
                    }
                    $parent->replies->push($newReply);
                }
            } else {
                if (! $announcement->replies) {
                    $announcement->setRelation('replies', collect());
                }
               // $announcement->replies->push($newReply);
                $this->loadAnnouncements();
            }
            break;
        }
    }
}


	public function getAnnouncementsProperty()
	{
	    $roleIds = auth()->user()->roles->pluck('id')->map(fn($id) => (string) $id)->toArray();

	    return AdminAnnouncement::where('display_announcement', 1)
	        ->where(function ($query) use ($roleIds) {
	            $query->whereNull('visible_roles');
	            foreach ($roleIds as $roleId) {
	                $query->orWhereRaw("JSON_CONTAINS(visible_roles, '\"$roleId\"')");
	            }
	        })
	        ->with(['replies.user', 'replies.replies.user'])
	        ->latest()
	        ->get();
	}
	// Listen for broadcasted event
protected $listeners = ['replyAdded' => 'loadAnnouncements'];

public function saveReply($announcementId)
{
    $replyText = $this->formData['reply'][$announcementId] ?? null;

    if (!$replyText) {
        $this->addError("formData.reply.$announcementId", 'Reply is required.');
        return;
    }

    $reply = AdminAnnouncementReply::create([
        'announcement_id' => $announcementId,
        'user_id' => auth()->id(),
        'reply' => $replyText,
    ]);

    // Reset only that reply input
    unset($this->formData['reply'][$announcementId]);

    // ✅ Instead of emitSelf
    $this->dispatch('$refresh'); // this will refresh THIS Livewire component
}





}


