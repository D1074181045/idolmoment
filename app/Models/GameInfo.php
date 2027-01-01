<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Arr;

class GameInfo extends Model
{
    use HasFactory;

    protected $table = 'game_info';

    protected $primaryKey = 'name';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name', 'nickname', 'use_character', 'popularity', 'reputation',
        'max_vitality', 'current_vitality', 'energy', 'resistance', 'charm',
        'rebirth_counter', 'graduate', 'signature', 'teetee', 'black_fan_until'
    ];

    protected $casts = [
        'black_fan_until' => 'datetime'
    ];

    protected $hidden = ['black_fan_until'];

    protected $appends = ['black_fan'];

    /**
     * 是否掛著「黑粉」稱號
     *
     * @return bool
     */
    public function getBlackFanAttribute() {
        return $this->black_fan_until !== null && $this->black_fan_until->isFuture();
    }

    /**
     * 該遊戲資料的使用者
     *
     * @return BelongsTo
     */
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'name', 'name');
    }

    /**
     * 玩家的冷卻時間
     *
     * @return HasOne
     */
    public function CoolDown()
    {
        return $this->hasOne('App\Models\CoolDown', 'name');
    }

    /**
     * 關聯使用的遊戲角色
     *
     * @return BelongsTo
     */
    public function GameCharacter() {
        return $this->belongsTo('App\Models\GameCharacter', 'use_character', 'en_name');
    }

    /**
     * 檢查是否建立過遊戲資料
     *
     *
     * @param $query
     * @param string $username
     * @return integer
     */
    public function scopeUserGameInfoBuilt($query, string $username) {
        return $query->where('name', '=', $username)->count();
    }

    /**
     * 檢查是否已有此暱稱
     *
     *
     * @param $query
     * @param string $nickname
     */
    public function scopeNickNameBuilt($query, string $nickname) {
        $query->where('nickname', '=', $nickname);
    }


    /**
     * 新增遊戲資料
     *
     * @param $query
     * @param array $array
     * @return mixed
     */
    public function scopeBuildDefaultGameInfo($query, array $array) {
        $name = Arr::get($array, 'name');
        $nickname = Arr::get($array, 'nickname');
        $use_character = Arr::get($array, 'use_character');
        $vitality = Arr::get($array, 'vitality');
        $energy = Arr::get($array, 'energy');
        $resistance = Arr::get($array, 'resistance');
        $charm = Arr::get($array, 'charm');

        return $query->firstOrCreate([
            'name' => $name,
        ], [
            'nickname' => $nickname,
            'use_character' => $use_character,
            'max_vitality' => $vitality,
            'current_vitality' => $vitality,
            'energy' => $energy,
            'resistance' => $resistance,
            'charm' => $charm
        ]);
    }

    /**
     * 關聯到like的數量
     *
     * @param $type
     * @return int
     */
    public function LikeTypeNum($type) {
        return $this->hasMany('App\Models\Like', 'to_name', 'name')
            ->where('type', $type)->count();
    }

    /**
     * 關聯到目前登入帳號的like type
     *
     * @param $from_name
     * @return int
     */
    public function SelectedLikeType($from_name) {
        $like = $this->hasMany('App\Models\Like', 'to_name', 'name')
            ->where('from_name', $from_name)
            ->first();

        if ($like)
            return $like->type;
        else
            return null;
    }

    /**
     * 活耀偶像列表
     *
     * @param $query
     * @param $user_popularity
     */
    public function scopeActiveIdol($query, $user_popularity) {
        $query->join('game_characters', 'game_info.use_character', '=', 'game_characters.en_name')
            ->where('popularity' , '<=', $user_popularity)
            ->select('name', 'use_character', 'img_file_name', 'popularity', 'reputation', 'nickname', 'signature', 'tc_name', 'graduate', 'black_fan_until')
            ->orderby('popularity', 'DESC');
    }

    /**
     * 查詢指定偶像
     *
     * @param $query
     * @param string $nickname
     */
    public function scopeSearchName($query, string $nickname) {
        $query->join('game_characters', 'game_info.use_character', '=', 'game_characters.en_name')
            ->where('nickname' , '=', $nickname)
            ->select('name', 'use_character', 'img_file_name', 'popularity', 'reputation', 'nickname', 'signature', 'tc_name', 'graduate', 'black_fan_until')
            ->orderby('popularity', 'DESC');
    }

    /**
     * 更改貼貼
     *
     * @param $teetee
     */
    public function update_teetee($teetee) {
        $this->update([
            'teetee' => $teetee
        ]);
    }

    /**
     * 更改簽名檔
     *
     * @param $signature
     */
    public function update_signature($signature) {
        $this->update([
            'signature' => $signature
        ]);
    }

    /**
     * 轉生的屬性調整
     *
     * @param $game_character
     */
    public function rebirth($game_character) {
        $this->update([
            'use_character' => $game_character->en_name,
            'popularity' => ceil($this['popularity'] / 10),
            // 與其他操作一致，名聲不會剛好是 0（-1 減半後會變成 0）
            'reputation' => ceil($this['reputation'] / 2) ?: 1,
            'max_vitality' => $game_character->vitality,
            'current_vitality' => $game_character->vitality,
            'energy' => $game_character->energy,
            'resistance' => $game_character->resistance,
            'charm' => $game_character->charm,
            'rebirth_counter' => $this->rebirth_counter + 1,
            'graduate' => false
        ]);
    }

    /**
     * 是否為能力提升
     *
     * @param $key
     * @return bool
     */
    public function isAbilityUpgrade($key) {
        return $this->{$key} > $this->getOriginal($key);
    }

    /**
     * 取得當前第一名的資料
     *
     * @param $query
     * @return bool
     */
    public function scopeGetTop1($query) {
        return $query->orderByDesc('popularity')->where('graduate', '!=', true)->first();
    }
}
