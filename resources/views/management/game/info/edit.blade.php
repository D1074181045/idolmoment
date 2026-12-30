@extends('management.app')
@section('title', '玩家資料編輯')
@section('title_h1', '玩家資料編輯')
@section('dog_content')

    <p style="text-align: center"><a href="{{ route('game-info.all') }}">返回首頁</a></p>
    @include('management.message.list')
    <form action="{{ route('game-info.update', $game_info->name) }}" method="POST">
        @csrf
        @method('patch')
        @include('management.game.info.form', ['submitButtonText' => '更新資料'])
    </form>

@endsection
