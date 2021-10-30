@extends('management.app')
@section('title', '角色列表')
@section('title_h1', '角色列表')
@section('dog_content')
    <table align="center">
        <tr>
            <td>目前角色數量：</td>
            <td><div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div></td>
        </tr>
    </table>
    <br/>
    <table align="center">
        <tr>
            <th>英文名稱</th>
            <th>中文名稱</th>
            <th>生命值</th>
            <th>精力</th>
            <th>抗壓性</th>
            <th>魅力</th>
            <th colspan="3">操作</th>
        </tr>

        </form>
        @foreach($game_characters as $game_character)
            <tr align="center">
                <td>{{ $game_character->en_name }}</td>
                <td>{{ $game_character->tc_name }}</td>
                <td>{{ $game_character->vitality }}</td>
                <td>{{ $game_character->energy }}</td>
                <td>{{ $game_character->resistance }}</td>
                <td>{{ $game_character->charm }}</td>
                <td>
                    <button onclick=location.href="{{ route('game-character.show', [$game_character->en_name, 1]) }}">顯示</button>
                </td>
                <td>
                    <button onclick=location.href="{{ route('game-character.edit', $game_character->en_name) }}">修改</button>
                </td>
            </tr>
        @endforeach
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
