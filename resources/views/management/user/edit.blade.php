@extends('management.app')
@section('title', '使用者編輯')
@section('title_h1', '使用者編輯')
@section('dog_content')

    <p style="text-align: center"><a href="{{ route('user.all') }}">返回首頁</a></p>
    @include('management.message.list')
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('patch')
        @include('management.user.form', ['submitButtonText' => '更新資料'])
    </form>

@endsection
