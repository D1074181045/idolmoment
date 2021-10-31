@extends('management.app')
@section('title', '使用者編輯')
@section('title_h1', '使用者編輯')
@section('dog_content')

    <p style="text-align: center"><a href="{{ route('user.all', 1) }}">返回首頁</a></p>
    @include('management.message.list')
    {!! Form::model($user, ['action' => ['\App\Http\Controllers\ManagementController@update_user', $user->id], 'method' => 'patch']) !!}
    @include('management.user.form', ['submitButtonText' => '更新資料'])
    {!! Form::close() !!}

@endsection
