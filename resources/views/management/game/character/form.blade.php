<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>英文名稱</td>
        <td>{!! Form::text('en_name', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>中文名稱</td>
        <td>{!! Form::text('tc_name', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>圖檔名稱</td>
        <td>{!! Form::text('img_file_name', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td>生命值 / 成長係數</td>
        <td class="d-flex align-items-center">
            {!! Form::text('vitality', null, ['class' => 'form-control']) !!}
            <div class="m-2">/</div>
            {!! Form::text('CharacterUpMag[vitality]', null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td>精力 / 成長係數</td>
        <td class="d-flex align-items-center">
            {!! Form::text('energy', null, ['class' => 'form-control']) !!}
            <div class="m-2">/</div>
            {!! Form::text('CharacterUpMag[energy]', null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td>抗壓性 / 成長係數</td>
        <td class="d-flex align-items-center">
            {!! Form::text('resistance', null, ['class' => 'form-control']) !!}
            <div class="m-2">/</div>
            {!! Form::text('CharacterUpMag[resistance]', null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td>魅力 / 成長係數</td>
        <td class="d-flex align-items-center">
            {!! Form::text('charm', null, ['class' => 'form-control']) !!}
            <div class="m-2">/</div>
            {!! Form::text('CharacterUpMag[charm]', null, ['class' => 'form-control']) !!}
        </td>
    </tr>
    <tr>
        <td>介紹</td>
        <td style="width: 300px;">{!! Form::textarea('introduction', null, ['class' => 'form-control']) !!}</td>
    </tr>
    <tr>
        <td colspan="2">
            {!! Form::submit('更新', ['class' => 'btn btn-info']) !!}
            {!! Form::reset('重新填寫', ['class' => 'btn btn-info']) !!}
        </td>
    </tr>
</table>
