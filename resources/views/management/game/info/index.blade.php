@extends('management.app')
@section('title', '玩家資料列表')
@section('title_h1', '玩家資料列表')
@section('dog_content')
    <div class="div_center">
        <span style="margin-bottom: 5px;">
            目前玩家數量：
            <div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div>
        </span>
        <span style="margin-bottom: 5px;">
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@search_game_info', 1], 'method' => 'get']) !!}
                查詢指定使用者
                {!! Form::text('name', $name ?? null, ['class' => "form-control",  'style' => 'display: inline;width: 100px']) !!}
                {!! Form::submit('查詢', ['class' =>"btn btn-info" ]) !!}
            {!! Form::close() !!}
        </span>
        <span style="margin-bottom: 5px;">
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@all_game_info', 1], 'method' => 'get']) !!}
                查詢全部
                {!! Form::submit('查詢', ['class' =>"btn btn-info" ]) !!}
            {!! Form::close() !!}
        </span>
    </div>
    <br/>
    <table class="table table-hover" style="min-width: 1050px;font-size: 14px;border: 1px solid var(--border-color);">
        <thead class="thead-light">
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
                <th style="width: 80px;">操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($game_infos as $game_info)
                <tr>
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
                        <a class="btn btn-info" href="{{ route('game-info.edit', $game_info->name) }}">修改</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @include('management.page')
@endsection
