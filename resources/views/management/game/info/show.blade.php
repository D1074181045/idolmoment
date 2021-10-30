@extends('management.app')
@section('title', '角色單一顯示')
@section('title_h1', '角色單一顯示')
@section('dog_content')
    <p align="center"><a href="{{ route('character.all', 1) }}">返回角色</a></p>

    <table align="center" style="text-align: center;">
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
    <table border="0" align="center">
        @if ($num_pages > 1)
            <td><a href="page=1">第一頁</a></td>
            <td><a href="page={{ ($num_pages-1) }}">上一頁</a></td>
        @endif
        @if ($num_pages < $total_pages)
            <td><a href="page={{ ($num_pages+1) }}">下一頁</a></td>
            <td><a href="page={{ $total_pages }}">最後頁</a></td>
        @endif
    </table>

    <table border="0" align="center">
        <tr>
            <td>
                頁數：
                @for ($i = 1; $i <= $total_pages; $i++)
                    @if ($i == $num_pages)
                        {{ $i . " " }}
                    @else
                        <a href="page={{ $i }}">{{ $i }}</a>
                    @endif
                @endfor
            </td>
        </tr>
    </table>

@endsection
