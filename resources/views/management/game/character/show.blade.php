@extends('management.app')
@section('title', '角色單一顯示')
@section('title_h1', '角色單一顯示')
@section('dog_content')
    <p style="text-align: center"><a href="{{ route('game-character.all') }}">返回角色列表</a></p>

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
            <td>圖檔名稱</td>
            <td>{{ $game_character->img_file_name }}</td>
        </tr>
        <tr>
            <td>生命值 / 成長係數</td>
            <td>{{ $game_character->vitality }} / {{ $game_character->CharacterUpMag->vitality }}</td>
        </tr>
        <tr>
            <td>精力 / 成長係數</td>
            <td>{{ $game_character->energy }} / {{ $game_character->CharacterUpMag->energy }}</td>
        </tr>
        <tr>
            <td>抗壓性 / 成長係數</td>
            <td>{{ $game_character->resistance }} / {{ $game_character->CharacterUpMag->resistance }}</td>
        </tr>
        <tr>
            <td>魅力 / 成長係數</td>
            <td>{{ $game_character->charm }} / {{ $game_character->CharacterUpMag->charm }}</td>
        </tr>
        <tr>
            <td>介紹</td>
            <td style="width: 300px;overflow-wrap: break-word;">{{ $game_character->introduction }}</td>
        </tr>
    </table>

    <table style="text-align: center;margin: 20px auto auto;">
        <tr>
            <th>
                新增擁有的使用者
            </th>
            <td>
                {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@create_own_character', $game_character->en_name]]) !!}
                {!! Form::text('name', null, ['class' => "form-control d-inline", 'style' => 'width: 150px;']) !!}
                {!! Form::submit('新增', ['class' => 'btn btn-info', 'style' => 'margin-left: 5px;']) !!}
                {!! Form::close() !!}
            </td>
        </tr>
    </table>

    <table style="text-align: center;margin: auto">
        <tr>
            <th colspan="{{ count($own_users) }}" style="text-align: center;color: #3085d6;">擁有的使用者 ({{ $total_records }})</th>
        </tr>
        <br/>
        @foreach($own_users as $user)
            <td><a href="{{ route('user.show', $user->id) }}">{{ $user->name }}</a></td>
        @endforeach
    </table>
    <br/>
    @include('management.page')
@endsection
