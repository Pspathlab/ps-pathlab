<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminAnnouncementReply extends Model
{
    protected $fillable = ['announcement_id', 'user_id', 'reply', 'parent_id'];

    public function announcement()
    {
        return $this->belongsTo(AdminAnnouncement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(AdminAnnouncementReply::class, 'parent_id');
    }
}


