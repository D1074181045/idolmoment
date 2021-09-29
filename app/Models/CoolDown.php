<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class CoolDown extends Model
{
    use HasFactory;

    protected $table = 'cool_down';

    protected $primaryKey = 'name';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'signature',
        'activity',
        'chat',
        'operating',
        'cooperation'
    ];

    /**
     * 玩家遊戲資料
     *
     */
    public function GameInfo() {
        return $this->belongsTo('App\Models\GameInfo', 'name', 'name');
    }

    /**
     * 玩家遊戲資料
     *
     * @param $query
     * @return false
     */
    public function scopeCurrentLoginUser($query) {
        $self_name = Auth::user()->name;

        if ($self_name)
            return $query->findOrFail($self_name);
        else
            return false;
    }

    public function update_signature($add_time) {
        $this->update([
            'signature' => Carbon::now()->addSeconds($add_time)
        ]);

        return $this->signature;
    }

    public function update_activity($add_time) {
        $this->update([
            'activity' => Carbon::now()->addSeconds($add_time)
        ]);

        return $this->activity;
    }

    public function update_chat($add_time) {
        $this->update([
            'chat' => Carbon::now()->addSeconds($add_time)
        ]);

        return $this->chat;
    }

    public function update_operating($add_time) {
        $this->update([
            'operating' => Carbon::now()->addSeconds($add_time)
        ]);

        return $this->operating;
    }

    public function update_cooperation($add_time) {
        $this->update([
            'cooperation' => Carbon::now()->addSeconds($add_time)
        ]);

        return $this->cooperation;
    }
}
