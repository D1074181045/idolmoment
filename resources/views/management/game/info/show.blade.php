@extends('management.app')
@section('title', '角色單一顯示')
@section('title_h1', '角色單一顯示')
@section('dog_content')
    <p style="text-align: center"><a href="{{ route('character.all', 1) }}">返回角色</a></p>

    <table style="text-align: center;margin: auto">
        <tr>
            <th>欄位</th>
            <th>資料</th>
        </tr>
        <tr>
            <td>英文名稱</td>
            <td>{{ $game_character->en_name }}</td>
        </tr>
        <tr>
            <td>中文名稱</td>
            <td>{{ $game_character->tc_name }}</td>
        </tr>
        <tr>
            <td>生命值</td>
            <td>{{ $game_character->vitality }}</td>
        </tr>
        <tr>
            <td>精力</td>
            <td>{{ $game_character->energy }}</td>
        </tr>
        <tr>
            <td>抗壓性</td>
            <td>{{ $game_character->resistance }}</td>
        </tr>
        <tr>
            <td>魅力</td>
            <td>{{ $game_character->charm }}</td>
        </tr>
        <tr>
            <td>介紹</td>
            <td style="width: 300px;">{{ $game_character->introduction }}</td>
        </tr>
    </table>
    <br/>
    @include('management.page')
@endsection
