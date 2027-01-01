<!doctype html>

<?php

use \App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

try {
    $self_name = Auth::user()->name;
} catch (Exception $e) {
    $self_name = "";
}

?>

<html lang="zh-tw">
<head>
    @include('global.head')
    @include('home.layouts.style')
</head>
<body class="dark">
@include('global.theme')
<div id="app" class="app" :class="{'is-chat': $route.name === 'chatroom'}">
    <app-nav self_name="{{ $self_name }}"
             management_url="{{ $self_name === 'administrator' ? route('management.index') : '' }}"
             v-on:logout="logout"></app-nav>
    <loading ref="loading"></loading>
    <scene-stage></scene-stage>
    <transition name="news">
        <button v-if="prompt_msg" :key="prompt_msg" type="button" id="prompt_msg" class="app-news" role="status" title="點一下關閉"
                :class="{'is-success': prompt_type === 'success'}" v-on:click="prompt_msg = null" v-text="prompt_msg"></button>
    </transition>
    <main class="app-main">
        <template v-if="loaded">
            <keep-alive>
                <router-view v-if="$route.meta.KeepAlive" :key="$route.path"></router-view>
            </keep-alive>
            <router-view v-if="!$route.meta.KeepAlive"></router-view>
        </template>
        @include('footer')
    </main>
    <chat-room v-if="show_chat"></chat-room>
</div>
<script>
    window.__REVERB_CONFIG__ = @json(config('broadcasting.connections.reverb.client'));
</script>
@include('home.layouts.script')
</body>
</html>
