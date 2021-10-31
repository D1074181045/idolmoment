@extends('management.app')
@section('title', '角色列表')
@section('title_h1', '角色列表')
@section('dog_content')
    <div class="div_center">
        <span>
            目前角色數量：
            <div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div>
        </span>
    </div>
    <br/>
    <table class="table table-hover" style="min-width: 833px;border: 1px solid var(--border-color);">
        <thead class="thead-light">
            <tr>
                <th>英文名稱</th>
                <th>中文名稱</th>
                <th>生命值</th>
                <th>精力</th>
                <th>抗壓性</th>
                <th>魅力</th>
                <th style="width: 138px;">操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($game_characters as $game_character)
                <tr>
                    <td>{{ $game_character->en_name }}</td>
                    <td>{{ $game_character->tc_name }}</td>
                    <td>{{ $game_character->vitality }}</td>
                    <td>{{ $game_character->energy }}</td>
                    <td>{{ $game_character->resistance }}</td>
                    <td>{{ $game_character->charm }}</td>
                    <td>
                        <a class="btn btn-info" href="{{ route('game-character.show', [$game_character->en_name, 1]) }}">顯示</a>
                        <a class="btn btn-info" href="{{ route('game-character.edit', $game_character->en_name) }}">修改</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @include('management.page')
@endsection
