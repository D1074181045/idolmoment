@extends('management.app')
@section('title', '角色編輯')
@section('title_h1', '角色編輯')
@section('dog_content')
    <p style="text-align: center"><a href="{{ route('game-character.all') }}">返回角色</a></p>
    @include('management.message.list')
    <form action="{{ route('game-character.update', $game_character->en_name) }}" method="POST">
        @csrf
        @method('patch')
        @include('management.game.character.form', ['submitButtonText' => '更新資料'])
    </form>
@endsection
