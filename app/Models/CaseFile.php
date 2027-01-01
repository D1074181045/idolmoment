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
        'losses', 'clues', 'expires_at', 'resolved_at', 'framed', 'assistant', 'cleared'
    ];

    // 真兇與嫁禍的對象只能在後端使用，避免不小心回傳給前端
    protected $hidden = ['culprit', 'framed'];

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
     * 被害人的貼貼是否還能為此案作證
     *
     * @param string $assistant_name
     * @return bool
     */
    public function can_assist(string $assistant_name) {
        return $this->assistant === null
            && !in_array($assistant_name, $this->suspects, true)
            // 只剩兩人時再排除一人，等於直接公布真兇
            && count($this->suspects) > 2;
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
