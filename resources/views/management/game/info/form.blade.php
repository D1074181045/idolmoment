<table border="1" align="center">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>暱稱</td>
        <td>{!! Form::text('nickname', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>使用角色</td>
        <td>
            {!! Form::select('use_character', $own_characters) !!}
        </td>
    </tr>
    <tr>
        <td>人氣</td>
        <td>{!! Form::text('popularity', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>名聲</td>
        <td>{!! Form::text('reputation', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>最大生命值</td>
        <td>{!! Form::text('max_vitality', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>目前生命值</td>
        <td>{!! Form::text('current_vitality', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>精力</td>
        <td>{!! Form::text('energy', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>抗壓性</td>
        <td>{!! Form::text('resistance', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>魅力</td>
        <td>{!! Form::text('charm', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>轉生次數</td>
        <td>{!! Form::text('rebirth_counter', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>畢業</td>
        <td>
            {!! Form::checkbox('graduate', null, null, ['onfocus' => 'this.select()']) !!}
        </td>
    </tr>
    <tr>
        <td>簽名</td>
        <td>{!! Form::text('signature', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td>貼貼</td>
        <td>{!! Form::text('teetee', null, ['onfocus' => 'this.select()']) !!}</td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            {!! Form::submit($submitButtonText) !!}
            {!! Form::reset('重新填寫') !!}
        </td>
    </tr>
</table>
