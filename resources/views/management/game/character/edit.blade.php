@extends('management.app')
@section('title', '角色編輯')
@section('title_h1', '角色編輯')
@section('dog_content')
    <p style="text-align: center"><a href="{{ route('game-character.all', 1) }}">返回角色</a></p>
    @include('management.message.list')
    {!! Form::model($game_character, ['action' => ['\App\Http\Controllers\ManagementController@update_game_character', $game_character->en_name], 'method' => 'patch']) !!}
    @include('management.game.character.form', ['submitButtonText' => '更新資料'])
    {!! Form::close() !!}
@endsection
