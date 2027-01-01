import Vue from 'vue';

import store from '~/store';
import router from '~/router/user';

import AuthMascots from '~/components/AuthMascots';
import Loading from '~/components/Loading';
import StageHero from '~/components/StageHero';

try {
    require('~/plugins/bootstrap');
    require('~/plugins/axios');

    router.beforeEach((to, from, next) => {
        router.app.$nextTick(() => {
            router.app.$refs.loading.start();
        })

        document.title = to.meta.title;
        store.commit('error_clear');
        next();
    });

    router.afterEach((to, from, next) => {
        router.app.$nextTick(() => {
            router.app.$refs.loading.finish(true);
        })
    })

    new Vue({
        el: '#app',
        components: {
            'auth-mascots': AuthMascots,
            loading: Loading,
            'stage-hero': StageHero
        },
        store,
        router
    });

} catch (e) {
    console.log(e);
}
