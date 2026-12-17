<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CrmNotification extends Model
{
    protected $table = 'crm_notifications';

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Notificare în panou. Nu se trimite nimic în afara platformei. */
    public static function notify(?int $userId, string $type, string $title, ?string $url = null): void
    {
        if ($userId) {
            self::create(['user_id' => $userId, 'type' => $type, 'title' => mb_substr($title, 0, 255), 'url' => $url]);
        }
    }

    public static function unreadFor(User $user): int
    {
        return self::where('user_id', $user->id)->whereNull('read_at')->count();
    }
}
