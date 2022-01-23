<?php

namespace App\Models;

use App\Notifications\ResetPassword as ResetPasswordNotification;
use App\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name', 'email', 'email_verified_at', 'password', 'remember_token',
        'logged_at'
    ];

    /**
     * 使用者遊戲資料
     *
     * @return HasOne
     */
    public function GameInfo()
    {
        return $this->hasOne('App\Models\GameInfo', 'name', 'name');
    }

    /**
     * 使用者擁有的角色
     *
     * @return BelongsToMany
     */
    public function OwnCharacter()
    {
        return $this->belongsToMany('App\Models\GameCharacter', 'own_characters',
            'name', 'character_name', 'name', 'en_name')
            ->orderBy('own_characters.created_at');
    }

    /**
     * 使用者是否擁有該角色
     *
     * @param $character_name
     * @return bool
     */
    public function OwnedCharacter($character_name) {
        return $this->OwnCharacter()->where('character_name', $character_name)->count() > 0;
    }

    /**
     * 新增使用者
     *
     *
     * @param $query
     * @param array $userinfo
     * @return
     */
    public function scopeBuildUser($query, array $userinfo) {
        return $query->firstOrCreate([
            'name' => $userinfo['username'],
        ], [
            'password' => Hash::make($userinfo['password'])
        ]);
    }

    public function scopeAlreadyEmail($query, $email) {
        return $query->where('email', $email)->count() > 0;
    }

    public function scopeEmailUnverified($query, $email) {
        $email = $query->where('email', $email);

        if ($email->count() > 0) {
            $e_user = $email->first();

            if ($e_user->hasVerifiedEmail())
                return false;

            if ($e_user->name !== Auth::user()->name)
                $e_user->forceFill(['email' => null])->save();
        }

        return true;
    }

    public function scopeEmailVerifyStatus($query, $email) {
        $email = $query->where('email', $email);

        if ($email->count() > 0) {
            return $email->first()->hasVerifiedEmail();
        }

        return false;
    }


    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    /**
     * Send the email verification notification.
     *
     * @param $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
