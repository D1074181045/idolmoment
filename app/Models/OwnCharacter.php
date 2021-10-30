<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class OwnCharacter extends Model
{
    use HasFactory;

    protected $table = 'own_characters';

    protected $fillable = [
        'id', 'name', 'character_name'
    ];

    /**
     * 關聯遊戲角色
     *
     * @return BelongsTo
     */
    public function GameCharacter() {
        return $this->belongsTo('App\Models\GameCharacter', 'character_name', 'en_name');
    }

    public function scopeBuildOwnCharacter($query, array $array) {
        $username = Arr::get($array, 'username');
        $character_name = Arr::get($array, 'character_name');

        return $query->firstOrCreate([
            'name' => $username,
            'character_name' => $character_name
        ]);
    }

    public function scopeBuildDefaultOwnCharacter($query, $username) {
        return $query->firstOrCreate([
            'name' => $username,
            'character_name' => 'Minato Aqua'
        ]);
    }
}
