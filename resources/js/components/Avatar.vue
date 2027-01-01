<template>
    <!-- 換角色時重新建立，img_error 會直接移除失敗的圖檔來源 -->
    <div class="avatar" v-if="img_file_name" :key="img_file_name">
        <picture>
            <template v-if="lazy">
                <source v-for="{type, ext} in source_list"
                        :type="type" :data-srcset="characters_img_path(img_file_name, ext)">
                <img
                    :data-src="characters_img_path(img_file_name, 'jpg')"
                    :alt="img_name" class="lazyload lazy-hidden"
                    v-on:error="img_error"
                >
            </template>
            <template v-else>
                <source v-for="{type, ext} in source_list"
                        :type="type" :srcset="characters_img_path(img_file_name, ext)">
                <img
                    :src="characters_img_path(img_file_name, 'jpg')"
                    :alt="img_name"
                    v-on:error="img_error"
                >
            </template>
        </picture>
    </div>
</template>

<script>
import {mapGetters} from 'vuex';

export default {
    props: ['img_file_name', 'img_name', 'lazy'],
    data: function () {
        return {
            source_list: [
                {type: 'image/webp', ext: 'webp'},
                {type: 'image/jpeg', ext: 'jpg'},
                {type: 'image/png', ext: 'png'},
            ]
        }
    },
    computed: mapGetters([
        'characters_img_path'
    ]),
    methods: {
        img_error: function (e) {
            e.target.parentNode.children[0].remove();

            let source_len = e.target.parentNode.children.length - 1;
            e.target.parentNode.children[source_len].src = e.target.parentNode.children[0].srcset;
        }
    }
}
</script>

<style scoped lang="scss">
    .avatar {
        overflow: hidden;
        background: #e9e0fb;

        img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 1;
            object-fit: cover;
        }
    }

    img.lazyload {
        transition: opacity 550ms ease-in;
        &.lazy-hidden {
            opacity: 0;
        }
        &.lazy-show {
            opacity: 1;
        }
    }
</style>
