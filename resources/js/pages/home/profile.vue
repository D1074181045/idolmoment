<template>
    <div>
        <div class="tb">
            <h3>玩家資料</h3>
            <div class="text-center" style="margin: 12px 0 12px 0;">
                <button type="button" class="btn btn-info" style="width: 115px;"
                        v-on:click="switch_show">{{ next_name }}
                </button>
            </div>
            <div v-if="profile_type === 'details'">
                <table class="table">
                    <tbody>
                    <tr>
                        <th class="table-active">暱稱</th>
                        <td>{{ opposite_profile.nickname }} <BlackFan v-if="opposite_profile.black_fan"/></td>
                        <td rowspan="2" style="width: 80px;">
                            <Avatar
                                :class_name="'img-big'"
                                :img_file_name="opposite_profile.game_character.img_file_name"
                                :img_name="opposite_profile.game_character.tc_name"
                                :lazy="false"
                            />
                        </td>
                    </tr>
                    <tr>
                        <th class="table-active">偶像</th>
                        <td>{{ opposite_profile.game_character.tc_name }}</td>
                    </tr>
                    <tr>
                        <th class="table-info">人氣</th>
                        <td>{{ NumberFormat(opposite_profile.popularity) }}</td>
                        <td>
                            <Like
                                :like_num="opposite_like_num"
                                :dislike_num="opposite_dislike_num"
                                :like_select="like_select"
                                :like_name="opposite_profile.name"
                                :can_seed="true"
                                v-on:like_event="like_event"
                            />
                        </td>
                    </tr>
                    <tr>
                        <th class="table-info">名聲</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.reputation) }}</td>
                    </tr>
                    <tr>
                        <th class="table-info">最大生命值</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.max_vitality) }}</td>
                    </tr>
                    <tr>
                        <th class="table-info">精力</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.energy) }}</td>
                    </tr>
                    <tr>
                        <th class="table-info">抗壓性</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.resistance) }}</td>
                    </tr>
                    <tr>
                        <th class="table-info">魅力</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.charm) }}</td>
                    </tr>
                    <tr>
                        <th class="table-primary">簽名檔</th>
                        <td colspan="2" style="color:#DC3545;">{{ opposite_profile.signature }}</td>
                    </tr>
                    <tr>
                        <th class="table-secondary">轉生次數</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.rebirth_counter) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div style="display: flex" v-else>
                <table style="width: 50%" class="table">
                    <tbody>
                    <tr>
                        <th class="table-active" colspan="2" style="text-align: center">
                            我的偶像
                        </th>
                    </tr>
                    <tr>
                        <td colspan="2" style="width: 80px;">
                            <Avatar
                                :class_name="'img-big'"
                                :img_file_name="self_profile.game_character.img_file_name"
                                :img_name="self_profile.game_character.tc_name"
                            />
                        </td>
                    </tr>
                    <tr>
                        <th class="table-active">暱稱</th>
                        <td>{{ self_profile.nickname }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">偶像</th>
                        <td>{{ self_profile.game_character.tc_name }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">人氣</th>
                        <td colspan="2">{{ NumberFormat(self_profile.popularity) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">名聲</th>
                        <td colspan="2">{{ NumberFormat(self_profile.reputation) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">最大生命值</th>
                        <td colspan="2">{{ NumberFormat(self_profile.max_vitality) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">精力</th>
                        <td colspan="2">{{ NumberFormat(self_profile.energy) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">抗壓性</th>
                        <td colspan="2">{{ NumberFormat(self_profile.resistance) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">魅力</th>
                        <td colspan="2">{{ NumberFormat(self_profile.charm) }}</td>
                    </tr>
                    </tbody>
                </table>
                <table style="width: 50%" class="table">
                    <tbody>
                    <tr>
                        <th class="table-active" colspan="2" style="text-align: center">
                            對方偶像
                        </th>
                    </tr>
                    <tr>
                        <td colspan="2" style="width: 80px;">
                            <Avatar
                                :class_name="'img-big'"
                                :img_file_name="opposite_profile.game_character.img_file_name"
                                :img_name="opposite_profile.game_character.tc_name"
                            />
                        </td>
                    </tr>
                    <tr>
                        <th class="table-active">暱稱</th>
                        <td>{{ opposite_profile.nickname }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">偶像</th>
                        <td>{{ opposite_profile.game_character.tc_name }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">人氣</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.popularity) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">名聲</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.reputation) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">最大生命值</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.max_vitality) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">精力</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.energy) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">抗壓性</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.resistance) }}</td>
                    </tr>
                    <tr>
                        <th class="table-active">魅力</th>
                        <td colspan="2">{{ NumberFormat(opposite_profile.charm) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tb" v-if="opposite_profile.name !== self_profile.name && opposite_loaded">
            <h3 v-if="opposite_profile.graduate">對方已畢業</h3>
            <h3 v-else-if="self_profile.graduate">你已畢業</h3>
            <h3 v-else>操作</h3>
            <div v-if="opposite_profile.graduate || self_profile.graduate">
                <div class="tb-gap" style="margin-left: -10px;">
                    <button type="button" class="btn btn-bottom btn-danger" disabled><scene-icon name="send-blade"/>寄刀片</button>
                    <button type="button" class="btn btn-bottom btn-danger" disabled><scene-icon name="defame"/>抹黑</button>
                    <button type="button" class="btn btn-bottom btn-info" disabled><scene-icon name="endorse"/>聲援</button>
                    <button type="button" class="btn btn-bottom btn-info" disabled><scene-icon name="donate"/>斗內</button>
                </div>
            </div>
            <div v-else>
                <p style="font-size: 14px;margin-top: 10px;margin-bottom: 0;">寄刀片和抹黑會留下線索，被對方揪出來會名聲大跌。</p>
                <msg v-if="operating_ban.time">
                    剩餘時間：{{ operating_ban.time }}
                </msg>
                <div class="tb-gap" style="margin-left: -10px;">
                    <button type="button" class="btn btn-bottom btn-danger" v-on:click="operating('send-blade')"
                            :disabled="operating_disabled || teetee_info.teetee_name === $route.params.name">
                        <scene-icon name="send-blade"/>寄刀片
                    </button>
                    <button type="button" class="btn btn-bottom btn-danger" v-on:click="operating('defame')"
                            :disabled="operating_disabled || teetee_info.teetee_name === $route.params.name">
                        <scene-icon name="defame"/>抹黑
                    </button>
                    <button type="button" class="btn btn-bottom btn-info" v-on:click="operating('endorse')"
                            :disabled="operating_disabled">
                        <scene-icon name="endorse"/>聲援
                    </button>
                    <button type="button" class="btn btn-bottom btn-info" v-on:click="operating('donate')"
                            :disabled="operating_disabled">
                        <scene-icon name="donate"/>斗內
                    </button>
                </div>
                <div class="frame" v-if="teetee_info.teetee_name !== $route.params.name">
                    <label>
                        <input type="checkbox" v-model="frame" :disabled="!can_frame"/>
                        攻擊時嫁禍給別人（花費 {{ NumberFormat(frame_energy) }} 精力{{ can_frame ? '' : '，目前精力不足' }}）
                    </label>
                    <template v-if="frame && can_frame">
                        <input type="text" class="form-control" maxlength="12" v-model="frame_nickname"
                               aria-label="嫁禍對象的暱稱" placeholder="對象的暱稱，留空則隨機"/>
                        <p>這次會留下一條指向對方的假線索。每案只能嫁禍一次，被揪出來會失去更多名聲。</p>
                    </template>
                </div>
            </div>
        </div>

        <div class="tb">
            <h3>獲得情報</h3>
            <div style="display: flex" v-for="(information, index) in information_list">
                <div style="color: rgb(153, 153, 153);user-select: none;width: 30px;">{{ index + 1 }}</div>
                <div style="display: flex;" v-html="information"></div>
            </div>
        </div>
    </div>
</template>

<script>
import {msg} from '~/styles';
import {mapActions, mapGetters, mapState} from "vuex";
import Avatar from "~/components/Avatar";
import BlackFan from "~/components/BlackFan";
import Like from "~/components/Like";
import SceneIcon from "~/components/scene/SceneIcon";
import {ability_changes} from "~/scenes";

export default {
    data: function () {
        return {
            information_list: [],
            next_name: null,
            opposite_like_num: 0,
            opposite_dislike_num: 0,
            like_select: null,
            opposite_profile: {game_character: {}},
            profile_type: localStorage.profile_type ? localStorage.profile_type : 'details',
            opposite_loaded: false,
            title: null,
            frame: false,
            frame_nickname: '',
        }
    },
    components: {
        msg,
        Avatar,
        BlackFan,
        Like,
        SceneIcon
    },
    computed: {
        ...mapState([
            'api_prefix',
            'teetee_info',
            'frame_energy'
        ]),
        ...mapState({
            self_profile: 'profile',
            operating_ban: state => state.ban_type.operating,
            operating_disabled: state => state.ban_type.operating.status
        }),
        ...mapGetters([
            'NumberFormat',
        ]),
        can_frame: function () {
            return this.self_profile.energy > this.frame_energy;
        }
    },
    mounted: function () {
        this.cool_down_rec({name: 'operating'});
    },
    activated: function () {
        if (this.title)
            document.title = this.title;

        this.show_profile_type(localStorage.profile_type);
        this.get_opposite_profile();
    },
    methods: {
        ...mapActions([
            'load_my_profile',
            'cool_down_rec',
            'play_scene'
        ]),
        show_profile_type: function (profile_type) {
            switch (profile_type) {
                case 'details':
                    this.details();
                    break;
                case 'comparison':
                    this.comparison();
                    break;
                default:
                    this.details();
                    break;
            }
        },
        get_profile_next_type: function () {
            switch (localStorage.profile_type) {
                case 'details':
                    return 'comparison';
                case 'comparison':
                    return 'details';
                default:
                    return 'comparison';
            }
        },
        get_opposite_profile: function () {
            const url = `${this.api_prefix}/profile/${this.$route.params.name}`;

            return axios.get(url)
                .then((res) => {
                    if (res.status) {
                        if (!this.title) document.title = this.title = `偶像資訊(${res.opposite_profile.nickname}) - 偶像時刻`;
                        this.opposite_like_num = res.opposite_like_num;
                        this.opposite_dislike_num = res.opposite_dislike_num;
                        this.like_select = res.like_select;
                        this.opposite_profile = res.opposite_profile;
                        this.opposite_loaded = true;
                    }
                })
        },
        switch_show: function () {
            let next_type = this.get_profile_next_type();
            this.show_profile_type(next_type);
        },
        details: function () {
            this.next_name = '查看能力比對';

            this.profile_type = localStorage.profile_type = 'details';
        },
        comparison: function () {
            this.next_name = '顯示詳細資料';

            this.profile_type = localStorage.profile_type = 'comparison';
        },
        operating: function (type) {
            if ((type === 'send-blade' || type === 'defame') && this.teetee_info.teetee_name === this.$route.params.name)
                return;
            if (this.operating_ban.time)
                return;

            const url = `${this.api_prefix}/operating`;
            this.operating_ban.status = true;

            const frame = this.frame && this.can_frame && (type === 'send-blade' || type === 'defame');

            axios.post(url, {
                opposite_name: this.$route.params.name,
                operating_type: type,
                ...(frame ? {frame, frame_nickname: this.frame_nickname} : {})
            }).then((res) => {
                if (res.status) {
                    this.cool_down_rec({name: 'operating', time: res.operating_time});

                    // 對方的目前生命值不公開，不列入變化
                    const {current_vitality, ...opposite_ability} = res.ability.opposite;

                    this.play_scene({
                        name: type,
                        changes: [
                            ...ability_changes(this.self_profile, res.ability.self),
                            ...ability_changes(this.opposite_profile, opposite_ability, '對方')
                        ]
                    });
                    if (frame) {
                        this.play_scene({name: 'frame'});
                        this.frame = false;
                        this.frame_nickname = '';
                    }
                    if (res.ability.opposite.graduate)
                        this.play_scene({name: 'graduate'});

                    Object.keys(res.ability.opposite).forEach((key) => {
                        this.opposite_profile[key] = res.ability.opposite[key];
                    });
                    Object.keys(res.ability.self).forEach((key) => {
                        this.self_profile[key] = res.ability.self[key];
                    });

                    this.information_list.push(res.information);
                }
            }).catch((res) => {
                if (frame && res && res.data)
                    Swal.fire({title: '沒有成功', text: res.data.message, icon: 'error'});

                this.load_my_profile().then(() => {
                    this.cool_down_rec({name: 'operating'});
                });
            });
        },
        like_event: function (val) {
            this.opposite_like_num = val.opposite_like_num;
            this.opposite_dislike_num = val.opposite_dislike_num;
            this.like_select = val.like_select;
        }
    }
}
</script>

<style scoped>
button.btn.btn-bottom {
    margin-bottom: 12px;
    margin-right: 3px;
}
.frame {
    font-size: 14px;
}

.frame label {
    margin: 0 0 6px;
    cursor: pointer;
}

.frame p {
    margin: 8px 0 0;
}
</style>
