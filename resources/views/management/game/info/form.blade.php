<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>暱稱</td>
        <td><input type="text" name="nickname" value="{{ old('nickname', $game_info->nickname) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>使用角色</td>
        <td>
            <select name="use_character" class="form-control">
                @foreach($own_characters as $charValue => $charLabel)
                    <option value="{{ $charValue }}" {{ (string) old('use_character', $game_info->use_character) === (string) $charValue ? 'selected' : '' }}>{{ $charLabel }}</option>
                @endforeach
            </select>
        </td>
    </tr>
    <tr>
        <td>人氣</td>
        <td><input type="text" name="popularity" value="{{ old('popularity', $game_info->popularity) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>名聲</td>
        <td><input type="text" name="reputation" value="{{ old('reputation', $game_info->reputation) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>最大生命值</td>
        <td><input type="text" name="max_vitality" value="{{ old('max_vitality', $game_info->max_vitality) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>目前生命值</td>
        <td><input type="text" name="current_vitality" value="{{ old('current_vitality', $game_info->current_vitality) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>精力</td>
        <td><input type="text" name="energy" value="{{ old('energy', $game_info->energy) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>抗壓性</td>
        <td><input type="text" name="resistance" value="{{ old('resistance', $game_info->resistance) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>魅力</td>
        <td><input type="text" name="charm" value="{{ old('charm', $game_info->charm) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>轉生次數</td>
        <td><input type="text" name="rebirth_counter" value="{{ old('rebirth_counter', $game_info->rebirth_counter) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>畢業</td>
        <td class="pl-2" style="text-align: left;">
            <input type="checkbox" name="graduate" value="1" {{ old('graduate', $game_info->graduate) ? 'checked' : '' }}>
        </td>
    </tr>
    <tr>
        <td>簽名</td>
        <td><input type="text" name="signature" value="{{ old('signature', $game_info->signature) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>貼貼</td>
        <td><input type="text" name="teetee" value="{{ old('teetee', $game_info->teetee) }}" class="form-control"></td>
    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" value="{{ $submitButtonText }}" class="btn btn-info">
            <input type="reset" value="重新填寫" class="btn btn-info">
        </td>
    </tr>
</table>
