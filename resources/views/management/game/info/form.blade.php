<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>暱稱</td>
        <td>{!! Form::text('nickname', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>使用角色</td>
        <td>
            {!! Form::select('use_character', $own_characters, null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td>人氣</td>
        <td>{!! Form::text('popularity', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>名聲</td>
        <td>{!! Form::text('reputation', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>最大生命值</td>
        <td>{!! Form::text('max_vitality', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>目前生命值</td>
        <td>{!! Form::text('current_vitality', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>精力</td>
        <td>{!! Form::text('energy', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>抗壓性</td>
        <td>{!! Form::text('resistance', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>魅力</td>
        <td>{!! Form::text('charm', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>轉生次數</td>
        <td>{!! Form::text('rebirth_counter', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>畢業</td>
        <td class="pl-2" style="text-align: left;">
            {!! Form::checkbox('graduate', null, null) !!}
        </td>
    </tr>
    <tr>
        <td>簽名</td>
        <td>{!! Form::text('signature', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>貼貼</td>
        <td>{!! Form::text('teetee', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td colspan="2">
            {!! Form::submit($submitButtonText, ['class' => 'btn btn-info']) !!}
            {!! Form::reset('重新填寫', ['class' => 'btn btn-info']) !!}
        </td>
    </tr>
</table>
