<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatRoom extends Model
{
    use HasFactory;

    protected $table = 'chat_room';

    protected $fillable = [
        'name', 'message'
    ];

    /**
     * 關聯到聊天用戶的遊戲資料
     *
     * @return BelongsTo
     */
    public function GameInfo() {
        return $this->belongsTo('App\Models\GameInfo', 'name', 'name');
    }

    public function scopeChatInfo($query) {
        $query->join('game_info', 'chat_room.name', '=', 'game_info.name')
            ->select('id', 'chat_room.name', 'nickname', 'message', 'chat_room.created_at')
            ->orderby('chat_room.created_at', 'ASC');
    }
}
