<template>
    <header class="app-side">
        <router-link class="app-brand" :to="{name: 'index'}">偶像時刻</router-link>

        <nav class="app-nav" aria-label="主選單" v-if="personal_profile_status">
            <router-link v-for="link in links" :key="link.to" :to="{name: link.to}" exact :class="link.class">
                <LineIcon :name="link.icon"/>
                <span class="long">{{ link.name }}</span>
                <span class="short">{{ link.short }}</span>
                <span class="count" v-if="link.count">{{ link.count }}</span>
            </router-link>
        </nav>

        <div class="app-account" ref="account" v-on:keyup.esc="open = false">
            <div class="who" v-if="personal_profile_status">
                <Avatar :img_file_name="profile.game_character.img_file_name" :img_name="profile.game_character.tc_name" :lazy="false"/>
                <span>{{ profile.nickname }}</span>
            </div>
            <LightSwitch/>
            <button type="button" class="icon-button" title="帳號選單" aria-label="帳號選單" :aria-expanded="String(open)"
                    v-if="self_name" v-on:click="open = !open">
                <LineIcon name="menu"/>
            </button>
            <div class="account-menu" v-if="open" v-on:click="open = false">
                <router-link :to="{name: 'update.password'}">修改密碼</router-link>
                <router-link :to="{name: 'verification.send'}">郵件驗證</router-link>
                <a v-if="management_url" :href="management_url">管理員頁面</a>
                <button type="button" id="logout" v-on:click="$emit('logout')">登出</button>
            </div>
        </div>
    </header>
</template>

<script>
import {mapState} from "vuex";
import Avatar from "./Avatar";
import LightSwitch from "./LightSwitch";
import LineIcon from "./LineIcon";

export default {
    props: {
        self_name: {type: String, default: ''},
        management_url: {type: String, default: ''}
    },
    data: function () {
        return {
            open: false
        }
    },
    components: {
        Avatar,
        LightSwitch,
        LineIcon
    },
    computed: {
        ...mapState([
            'personal_profile_status',
            'profile',
            'open_cases'
        ]),
        links: function () {
            return [
                {to: 'index', icon: 'home', name: '我的偶像', short: '偶像'},
                {to: 'active-idol', icon: 'people', name: '活躍偶像', short: '活躍'},
                {to: 'rebirth', icon: 'rebirth', name: '偶像轉生', short: '轉生'},
                {to: 'casebook', icon: 'search', name: '案件簿', short: '案件', count: this.open_cases},
                {to: 'chatroom', icon: 'chat', name: '聊天室', short: '聊天', class: 'to-chat'}
            ];
        }
    },
    mounted: function () {
        document.addEventListener('click', this.click_outside);
    },
    beforeDestroy: function () {
        document.removeEventListener('click', this.click_outside);
    },
    methods: {
        click_outside: function (e) {
            if (!this.$refs.account.contains(e.target)) this.open = false;
        }
    }
}
</script>
