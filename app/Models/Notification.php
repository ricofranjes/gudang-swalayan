<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'request_id',
        'extra',
        'title',
        'message',
        'type',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function markAsRead()
    {
        $this->is_read = true;
        $this->read_at = now();
        $this->save();
    }

    public static function createForUser($userId, $title, $message, $type, $requestId = null)
    {
        return self::create([
            'user_id' => $userId,
            'request_id' => $requestId,
            'extra' => null,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }

    public static function createForUserWithExtra($userId, $title, $message, $type, $extra = null)
    {
        return self::create([
            'user_id' => $userId,
            'request_id' => null,
            'extra' => is_array($extra) ? json_encode($extra) : $extra,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }
}
