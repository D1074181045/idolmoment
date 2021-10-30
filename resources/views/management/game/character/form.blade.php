<table align="center" style="text-align: center;">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>英文名稱</td>
        <td>{!! Form::text('en_name', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>中文名稱</td>
        <td>{!! Form::text('tc_name', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>生命值</td>
        <td>{!! Form::text('vitality', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>精力</td>
        <td>{!! Form::text('energy', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>抗壓性</td>
        <td>{!! Form::text('resistance', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>魅力</td>
        <td>{!! Form::text('charm', null, ['onfocus' => 'this.select()', 'style' => 'text-align: center;']) !!}</td>
    </tr>
    <tr>
        <td>介紹</td>
        <td style="width: 300px;">{!! Form::textarea('introduction', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            {!! Form::submit('更新') !!}
            {!! Form::reset('重新填寫') !!}
        </td>
    </tr>
</table>
