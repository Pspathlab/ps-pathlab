<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminAnnouncement extends Model
{
     protected $fillable = [
        'display_announcement',
        'title',
        'announcement_message',
        'image',
        'visible_roles',
    ];

    protected $casts = [
        'display_announcement' => 'boolean',
        'visible_roles' => 'array', // stores JSON as array
    ];

    public function replies()
    {
        return $this->hasMany(AdminAnnouncementReply::class, 'announcement_id')->whereNull('parent_id');
    }


}
