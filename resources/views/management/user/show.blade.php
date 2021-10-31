@extends('management.app')
@section('title', '使用者單一顯示')
@section('title_h1', '使用者單一顯示')
@section('dog_content')
    <p align="center"><a href="{{ route('user.all', 1) }}">返回首頁</a></p>

    <table style="text-align: center;margin: auto">
        <tr>
            <th>欄位</th>
            <th>資料</th>
        </tr>
        <tr>
            <td>帳號</td>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <td>密碼</td>
            <td>*********</td>
        </tr>
        <tr>
            <td>郵件</td>
            <td>{{ $user->email ?? 'None' }}</td>
        </tr>
        <tr>
            <td>驗證時間</td>
            <td>{{ $user->email_verified_at ?? 'None' }}</td>
        </tr>
        <tr>
            <td>登入時間</td>
            <td>{{ $user->logged_at ?? 'None' }}</td>
        </tr>
        <tr>
            <td>創建時間</td>
            <td>{{ $user->created_at ?? 'None' }}</td>
        </tr>
    </table>
    <br/>
    <table style="text-align: center;margin: auto;">
        <thead>
            <tr>
                <th colspan="14" style="color: #3085d6">玩家遊戲資料</th>
            </tr>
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
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @if($game_info !== null)
                <tr>
                    <td>{{ $game_info->nickname }}</td>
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
            @endif
        </tbody>
    </table>
    <br/>
    <table style="text-align: center;margin: auto">
        <tr>
            <th colspan="14" style="color: #3085d6; text-align: center">擁有的角色 ({{ $total_records }})</th>
        </tr>
        <tr>
            <th>英文名稱</th>
            <th>中文名稱</th>
        </tr>
        @foreach($own_characters as $character)
            <tr align="center">
                <td><a href="{{ route('game-character.show', [$character->en_name, 1]) }}">{{ $character->en_name }}</a></td>
                <td>{{ $character->tc_name }}</td>
            </tr>
        @endforeach
    </table>
    <br/>
    @include('management.page')
@endsection
