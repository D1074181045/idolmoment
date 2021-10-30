@extends('management.app')
@section('title', '玩家資料列表')
@section('title_h1', '玩家資料列表')
@section('dog_content')
    <table align="center">
        <tr>
            <td>目前玩家數量：</td>
            <td><div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div></td>
        </tr>
        <tr>
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@search_game_info', 1], 'method' => 'get']) !!}
            <td>查詢指定使用者</td>
            <td>{!! Form::text('name', $name ?? null, ['onfocus' => 'this.select()', 'style' => 'width: 100px']) !!} {!! Form::submit('查詢') !!}</td>
            {!! Form::close() !!}
        </tr>
        <tr>
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@all_game_info', 1], 'method' => 'get']) !!}
            <td>查詢全部</td>
            <td>{!! Form::submit('查詢') !!}</td>
            {!! Form::close() !!}
        </tr>
    </table>
    <br/>

    <table align="center">
        <tr>
            <th>暱稱</th>
            <th>使用角色</th>
            <th>人氣</th>
            <th>名聲</th>
            <th>最大生命值</th>
            <th>目前生命值</th>
            <th>精力</th>
            <th>抗壓性</th>
            <th>魅力</th>
            <th>轉生次數</th>
            <th>畢業</th>
            <th>簽名</th>
            <th>貼貼</th>
            <th colspan="3">操作</th>
        </tr>
        @foreach($game_infos as $game_info)
            <tr align="center">
                <td><a href="{{ route('user.show', [$game_info->User->id, 1]) }}">{{ $game_info->nickname }}</a></td>
                <td><a href="{{ route('game-character.show', [$game_info->use_character, 1]) }}">{{ $game_info->GameCharacter->tc_name }}</a></td>
                <td>{{ $game_info->popularity }}</td>
                <td>{{ $game_info->reputation }}</td>
                <td>{{ $game_info->max_vitality }}</td>
                <td>{{ $game_info->current_vitality }}</td>
                <td>{{ $game_info->energy }}</td>
                <td>{{ $game_info->resistance }}</td>
                <td>{{ $game_info->charm }}</td>
                <td>{{ $game_info->rebirth_counter }}</td>
                <td>{{ $game_info->graduate ? 'Yes' : 'No' }}</td>
                <td>{{ $game_info->signature }}</td>
                <td>{{ $game_info->teetee }}</td>
                <td>
                    <button onclick=location.href="{{ route('game-info.edit', $game_info->name) }}">修改</button>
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
