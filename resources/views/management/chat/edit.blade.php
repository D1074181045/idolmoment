@extends('management.app')
@section('title', '玩家資料編輯')
@section('title_h1', '玩家資料編輯')
@section('dog_content')

    <p style="text-align: center"><a href="{{ route('chat.all') }}">返回首頁</a></p>
    @include('management.message.list')
    <form action="{{ route('chat.update', $chat->id) }}" method="POST">
        @csrf
        @method('patch')
        @include('management.chat.form', ['submitButtonText' => '更新資料'])
    </form>

@endsection
