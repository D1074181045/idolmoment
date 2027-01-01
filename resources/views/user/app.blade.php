<!DOCTYPE html>
<html lang="zh-tw">
<head>
    @include('global.head')
    @include('user.layouts.style')
</head>
<body class="dark">
@include('global.theme')
<div id="app" class="auth">
    <loading ref="loading"></loading>
    <stage-hero class="auth-stage">
        <a class="auth-brand" href="{{ url('/') }}">偶像時刻</a>
        <auth-mascots></auth-mascots>
        <router-view></router-view>
        @include('footer')
    </stage-hero>
</div>
@include('user.layouts.script')
</body>
</html>

