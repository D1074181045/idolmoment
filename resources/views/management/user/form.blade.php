<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>帳號</td>
        <td>{!! Form::text('name', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>密碼</td>
        <td>{{ Form::input('password', 'password', '*********', ['class' => 'form-control']) }}</td>
    </tr>
    <tr>
        <td>郵件</td>
        <td>{!! Form::text('email', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>郵件驗證</td>
        <td>{{ Form::input('dateTime-local', 'email_verified_at', ($user->email_verified_at ? date('Y-m-d\TH:i:s', strtotime($user->email_verified_at)) : ''), ['class' => 'form-control',  'step' => 1]) }}</td>
    </tr>
    <tr>
        <td colspan="2">
            {!! Form::submit($submitButtonText, ['class' => 'btn btn-info']) !!}
            {!! Form::reset('重新填寫', ['class' => 'btn btn-info']) !!}
        </td>
    </tr>
</table>
