<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GameCharacter extends Model
{
    use HasFactory;

    protected $table = 'game_characters';

    protected $primaryKey = 'en_name';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'en_name', 'tc_name', 'img_file_name', 'vitality', 'energy', 'resistance',
        'charm', 'introduction', 'created_at', 'updated_at'
    ];

    /**
     * 關聯角色能力倍率
     *
     * @return HasOne
     */
    public function CharacterUpMag() {
        return $this->hasOne('App\Models\CharacterUpMag', 'character_name', 'en_name');
    }

    /**
     * 擁有此角色的使用者
     *
     * @return BelongsToMany
     */
    public function OwnUser() {
        return $this->belongsToMany('App\Models\User', 'own_characters',
            'character_name', 'name', 'en_name', 'name');
    }
}
