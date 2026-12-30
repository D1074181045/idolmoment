<table style="text-align: center;margin: auto">
    <tr>
        <th>欄位</th>
        <th>資料</th>
    </tr>
    <tr>
        <td>帳號</td>
        <td><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>密碼</td>
        <td><input type="password" name="password" value="*********" class="form-control"></td>
    </tr>
    <tr>
        <td>郵件</td>
        <td><input type="text" name="email" value="{{ old('email', $user->email) }}" class="form-control"></td>
    </tr>
    <tr>
        <td>郵件驗證</td>
        <td><input type="dateTime-local" name="email_verified_at" value="{{ old('email_verified_at', $user->email_verified_at ? date('Y-m-d\TH:i:s', strtotime($user->email_verified_at)) : '') }}" class="form-control" step="1"></td>
    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" value="{{ $submitButtonText }}" class="btn btn-info">
            <input type="reset" value="重新填寫" class="btn btn-info">
        </td>
    </tr>
</table>
