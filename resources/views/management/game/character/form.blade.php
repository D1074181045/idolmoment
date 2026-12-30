<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>英文名稱</td>
        <td><input type="text" name="en_name" value="{{ old('en_name', $game_character->en_name) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>中文名稱</td>
        <td><input type="text" name="tc_name" value="{{ old('tc_name', $game_character->tc_name) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>圖檔名稱</td>
        <td><input type="text" name="img_file_name" value="{{ old('img_file_name', $game_character->img_file_name) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>生命值 / 成長係數</td>
        <td class="d-flex align-items-center">
            <input type="text" name="vitality" value="{{ old('vitality', $game_character->vitality) }}" class="form-control">
            <div class="m-2">/</div>
            <input type="text" name="CharacterUpMag[vitality]" value="{{ old('CharacterUpMag.vitality', optional($game_character->CharacterUpMag)->vitality) }}" class="form-control">
        </td>
    </tr>
    <tr>
        <td>精力 / 成長係數</td>
        <td class="d-flex align-items-center">
            <input type="text" name="energy" value="{{ old('energy', $game_character->energy) }}" class="form-control">
            <div class="m-2">/</div>
            <input type="text" name="CharacterUpMag[energy]" value="{{ old('CharacterUpMag.energy', optional($game_character->CharacterUpMag)->energy) }}" class="form-control">
        </td>
    </tr>
    <tr>
        <td>抗壓性 / 成長係數</td>
        <td class="d-flex align-items-center">
            <input type="text" name="resistance" value="{{ old('resistance', $game_character->resistance) }}" class="form-control">
            <div class="m-2">/</div>
            <input type="text" name="CharacterUpMag[resistance]" value="{{ old('CharacterUpMag.resistance', optional($game_character->CharacterUpMag)->resistance) }}" class="form-control">
        </td>
    </tr>
    <tr>
        <td>魅力 / 成長係數</td>
        <td class="d-flex align-items-center">
            <input type="text" name="charm" value="{{ old('charm', $game_character->charm) }}" class="form-control">
            <div class="m-2">/</div>
            <input type="text" name="CharacterUpMag[charm]" value="{{ old('CharacterUpMag.charm', optional($game_character->CharacterUpMag)->charm) }}" class="form-control">
        </td>
    </tr>
    <tr>
        <td>介紹</td>
        <td style="width: 300px;"><textarea name="introduction" class="form-control">{{ old('introduction', $game_character->introduction) }}</textarea></td>
    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" value="更新" class="btn btn-info">
            <input type="reset" value="重新填寫" class="btn btn-info">
        </td>
    </tr>
</table>
