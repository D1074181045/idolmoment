<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseFile extends Model
{
    protected $table = 'case_files';

    protected $fillable = [
        'victim', 'culprit', 'accused', 'status', 'suspects', 'attacks',
        'losses', 'clues', 'expires_at', 'resolved_at'
    ];

    // 真兇只能在後端使用，避免不小心回傳給前端
    protected $hidden = ['culprit'];

    protected $casts = [
        'suspects' => 'array',
        'attacks' => 'array',
        'losses' => 'array',
        'clues' => 'array',
        'expires_at' => 'datetime',
        'resolved_at' => 'datetime'
    ];

    /**
     * 被害人的遊戲資料
     *
     * @return BelongsTo
     */
    public function Victim() {
        return $this->belongsTo('App\Models\GameInfo', 'victim', 'name');
    }

    /**
     * 還可以指認的案件
     *
     * @param $query
     */
    public function scopeOpen($query) {
        $query->where('status', 'open')->where('expires_at', '>', Carbon::now());
    }
}
