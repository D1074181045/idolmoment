<table align="center" style="text-align: center;">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>帳號</td>
        <td>{!! Form::text('name', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>密碼</td>
        <td>{{ Form::input('password', 'password', '*********', ['style' => 'text-align: center;']) }}</td>
    </tr>
    <tr>
        <td>郵件</td>
        <td>{!! Form::text('email', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            {!! Form::submit($submitButtonText) !!}
            {!! Form::reset('重新填寫') !!}
        </td>
    </tr>
</table>
