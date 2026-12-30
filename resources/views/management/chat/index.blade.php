@extends('management.app')
@section('title', '聊天列表')
@section('title_h1', '聊天列表')
@section('dog_content')
    <div class="div_center">
        <span style="margin-bottom: 5px;">
            訊息總數：<div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div>
        </span>
    </div>
    <br/>
    <table class="table table-hover" style="min-width: 1000px;border: 1px solid var(--border-color);">
        <thead class="thead-light">
            <tr>
                <th style="max-width: 192px;">暱稱</th>
                <th style="width: 500px">訊息</th>
                <th>創建日期</th>
                <th style="width: 200px;">操作</th>
            </tr>
        </thead>
        <tbody>
        @foreach($chats as $chat)
            <tr>
                <td style="word-break: break-all;">
                    <a style="max-width: 192px;" class="d-block" href="{{ route('user.show', $chat->GameInfo->User->id) }}">{{ $chat->nickname }}</a>
                </td>
                <td>
                    <div style="width: 500px;white-space: nowrap;text-overflow: ellipsis;overflow: hidden;" class="d-block">{{ $chat->message }}</div>
                </td>
                <td>{{ $chat->created_at }}</td>

                <td>
                    <a class="btn btn-info" href="{{ route('chat.show', $chat->id) }}">顯示</a>
                    <a class="btn btn-info" href="{{ route('chat.edit', $chat->id) }}">修改</a>
                    <form action="{{ route('chat.delete', $chat->id) }}" method="POST" style="display: unset;">
                        @csrf
                        @method('delete')
                        <input class="btn btn-info" type="submit" value="刪除" onclick="return confirm('確定刪除？');"/>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @include('management.page')
@endsection
