@extends('management.app')
@section('title', '使用者列表')
@section('title_h1', '使用者列表')
@section('dog_content')
    <table align="center">
        <tr>
            <td>查詢使用者人數：</td>
            <td><div style="color: red;display:inline;font-weight:bold;">{{ $total_records }}</div></td>
        </tr>
        <tr>
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@search_user', 1], 'method' => 'get']) !!}
            <td>查詢指定使用者</td>
            <td>{!! Form::text('name', $name ?? null, ['onfocus' => 'this.select()', 'style' => 'width: 100px']) !!} {!! Form::submit('查詢') !!}</td>
            {!! Form::close() !!}
        </tr>
        <tr>
            {!! Form::open(['action' => ['\App\Http\Controllers\ManagementController@all_user', 1], 'method' => 'get']) !!}
            <td>查詢全部</td>
            <td>{!! Form::submit('查詢') !!}</td>
            {!! Form::close() !!}
        </tr>
    </table>
    <br/>
    <table align="center">
        <tr>
            <th>帳號</th>
            <th>郵件</th>
            <th>驗證日期</th>
            <th>登入日期</th>
            <th>創建日期</th>
            <th colspan="3">操作</th>
        </tr>

        </form>
        @foreach($users as $user)
            <tr align="center">
                <td>{{ $user->name }}</td>
                <td>{{ $user->email ?? 'None' }}</td>
                <td>{{ $user->email_verified_at ? date('Y-m-d', strtotime($user->email_verified_at)) : 'None' }}</td>
                <td>{{ $user->logged_at ? date('Y-m-d', strtotime($user->logged_at)) : 'None' }}</td>
                <td>{{ $user->created_at->toDateString() }}</td>

                <td>
                    <button onclick=location.href="{{ route('user.show', [$user->id, 1]) }}">顯示</button>
                </td>
                <td>
                    <button onclick=location.href="{{ route('user.edit', $user->id) }}">修改</button>
                </td>
            </tr>
        @endforeach
    </table>
    <br/>
    <table border="0" align="center">
        @if ($num_pages > 1)
            <td><a href="page=1?{{ isset($name) ? 'name=' . $name : '' }}">第一頁</a></td>
            <td><a href="page={{ ($num_pages-1) }}?{{ isset($name) ? 'name=' . $name : '' }}">上一頁</a></td>
        @endif
        @if ($num_pages < $total_pages)
            <td><a href="page={{ ($num_pages+1) }}?{{ isset($name) ? 'name=' . $name : '' }}">下一頁</a></td>
            <td><a href="page={{ $total_pages }}?{{ isset($name) ? 'name=' . $name : '' }}">最後頁</a></td>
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
                        <a href="page={{ $i }}?{{ isset($name) ? 'name=' . $name : '' }}">{{ $i }}</a>
                    @endif
                @endfor
            </td>
        </tr>
    </table>
@endsection
