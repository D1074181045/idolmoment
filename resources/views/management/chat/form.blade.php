<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>暱稱</td>
        <td>{!! Form::text('nickname', null, ['class' => 'form-control', 'disabled' => true]) !!}</td>
    </tr>
    <tr>
        <td>使用者帳號</td>
        <td>{!! Form::text('name', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>訊息</td>
        <td>
            {!! Form::textarea('message', null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td colspan="2">
            {!! Form::submit($submitButtonText, ['class' => 'btn btn-info']) !!}
            {!! Form::reset('重新填寫', ['class' => 'btn btn-info']) !!}
        </td>
    </tr>
</table>
