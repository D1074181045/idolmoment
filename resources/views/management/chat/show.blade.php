@extends('management.app')
@section('title', '使用者單一顯示')
@section('title_h1', '使用者單一顯示')
@section('dog_content')
    <p align="center"><a href="{{ route('chat.all') }}">返回首頁</a></p>

    <table style="text-align: center;margin: auto">
        <tr>
            <th>欄位</th>
            <th>資料</th>
        </tr>
        <tr>
            <td>暱稱</td>
            <td>{{ $chat->nickname }}</td>
        </tr>
        <tr>
            <td>使用者帳號</td>
            <td>{{ $chat->name }}</td>
        </tr>
        <tr>
            <td>創建時間</td>
            <td>{{ $chat->created_at }}</td>
        </tr>
        <tr>
            <td>訊息</td>
            <td>
                <div style="width: 300px;overflow-wrap: break-word;">{{ $chat->message }}</div>
            </td>
        </tr>
    </table>
    <br/>
    @include('management.page')
@endsection
