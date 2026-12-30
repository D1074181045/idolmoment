<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>暱稱</td>
        <td><input type="text" name="nickname" value="{{ old('nickname', $chat->nickname) }}" class="form-control" disabled></td>
    </tr>
    <tr>
        <td>使用者帳號</td>
        <td><input type="text" name="name" value="{{ old('name', $chat->name) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>訊息</td>
        <td>
            <textarea name="message" class="form-control">{{ old('message', $chat->message) }}</textarea>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" value="{{ $submitButtonText }}" class="btn btn-info">
            <input type="reset" value="重新填寫" class="btn btn-info">
        </td>
    </tr>
</table>
