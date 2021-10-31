@extends('management.app')
@section('title', '使用者列表')
@section('title_h1', '使用者列表')
@section('dog_content')
    <div class="div_center">
        <span style="margin-bottom: 5px;">
            查詢使用者人數：<div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div>
        </span>
        <span style="margin-bottom: 5px;">
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@search_user', 1], 'method' => 'get']) !!}
                查詢指定使用者
                {!! Form::text('name', $name ?? null, ['class' => "form-control", 'style' => 'display: inline;width: 100px']) !!}
                {!! Form::submit('查詢', ['class' =>"btn btn-info" ]) !!}
            {!! Form::close() !!}
        </span>
        <span style="margin-bottom: 5px;">
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@all_user', 1], 'method' => 'get']) !!}
                查詢全部
                {!! Form::submit('查詢', ['class' =>"btn btn-info" ]) !!}
            {!! Form::close() !!}
        </span>
    </div>
    <br/>
    <table class="table table-hover" style="min-width: 833px;border: 1px solid var(--border-color);">
        <thead class="thead-light">
            <tr>
                <th>帳號</th>
                <th>郵件</th>
                <th>驗證日期</th>
                <th>登入日期</th>
                <th>創建日期</th>
                <th style="width: 138px;">操作</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email ?? 'None' }}</td>
                <td>{{ $user->email_verified_at ? date('Y-m-d', strtotime($user->email_verified_at)) : 'None' }}</td>
                <td>{{ $user->logged_at ? date('Y-m-d', strtotime($user->logged_at)) : 'None' }}</td>
                <td>{{ $user->created_at->toDateString() }}</td>

                <td>
                    <a class="btn btn-info" href="{{ route('user.show', [$user->id, 1]) }}">顯示</a>
                    <a class="btn btn-info" href="{{ route('user.edit', $user->id) }}">修改</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @include('management.page')
@endsection
