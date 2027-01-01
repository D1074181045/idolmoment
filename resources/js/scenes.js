import Live from '~/components/scene/acts/Live';
import RoastLive from '~/components/scene/acts/RoastLive';
import GoodDeeds from '~/components/scene/acts/GoodDeeds';
import Sleep from '~/components/scene/acts/Sleep';
import Meditation from '~/components/scene/acts/Meditation';
import OrdinaryGame from '~/components/scene/acts/OrdinaryGame';
import TacitGame from '~/components/scene/acts/TacitGame';
import SendBlade from '~/components/scene/acts/SendBlade';
import Defame from '~/components/scene/acts/Defame';
import Endorse from '~/components/scene/acts/Endorse';
import Donate from '~/components/scene/acts/Donate';
import Graduate from '~/components/scene/acts/Graduate';
import Rebirth from '~/components/scene/acts/Rebirth';
import Unlock from '~/components/scene/acts/Unlock';
import Signature from '~/components/scene/acts/Signature';
import Teetee from '~/components/scene/acts/Teetee';
import Debut from '~/components/scene/acts/Debut';
import PressConference from '~/components/scene/acts/PressConference';
import Frame from '~/components/scene/acts/Frame';
import Testify from '~/components/scene/acts/Testify';

/**
 * 每個功能對應的小劇場
 *
 * act:      場景元件
 * backdrop: 背景（stage / day / night / room / storm）
 * title:    標題
 * text:     說明
 * props:    傳給場景元件的參數
 * closing:  結束時是否拉上布幕
 */
export const scenes = {
    // 個人活動
    'live': {act: Live, backdrop: 'stage', title: '直播', text: '聊天室刷起了滿滿的愛心'},
    'roast-live': {act: RoastLive, backdrop: 'stage', title: '毒舌直播', text: '嘴上不留情，話題燒起來了'},
    'do-good-things': {act: GoodDeeds, backdrop: 'day', title: '做善事', text: '小小的善意開花了'},
    'go-to-sleep': {act: Sleep, backdrop: 'night', title: '睡覺', text: '好好睡一覺，明天再上台'},
    'meditation': {act: Meditation, backdrop: 'night', title: '打坐', text: '心靜下來，精力回來了'},

    // 合作活動
    'play-ordinary-game': {act: OrdinaryGame, backdrop: 'room', title: '玩普通遊戲', text: '再一場就好，真的最後一場'},
    'play-tacit-game': {act: TacitGame, backdrop: 'stage', title: '玩默契遊戲', text: '不用說話也懂彼此在想什麼'},

    // 對其他偶像的操作
    'send-blade': {act: SendBlade, backdrop: 'storm', title: '寄刀片', text: '一封不懷好意的信寄出去了'},
    'defame': {act: Defame, backdrop: 'storm', title: '抹黑', text: '奇怪的頭條登上了版面'},
    'endorse': {act: Endorse, backdrop: 'stage', title: '聲援', text: '應援聲傳到對方那裡了'},
    'donate': {act: Donate, backdrop: 'stage', title: '斗內', text: '對方收到禮物，精神都來了'},
    'graduate': {act: Graduate, backdrop: 'stage', title: '畢業', text: '對方鞠了最後一個躬，布幕落下', closing: true},

    // 被其他偶像操作
    'received-send-blade': {act: SendBlade, backdrop: 'storm', title: '收到刀片', text: '是誰寄來的？到案件簿找線索', props: {received: true}},
    'received-defame': {act: Defame, backdrop: 'storm', title: '被抹黑了', text: '是誰放出的消息？到案件簿找線索', props: {received: true}},
    'received-endorse': {act: Endorse, backdrop: 'stage', title: '受到聲援', text: '有人在為你應援', props: {received: true}},
    'received-donate': {act: Donate, backdrop: 'stage', title: '收到斗內', text: '有人送來了一份禮物', props: {received: true}},

    'received-graduate': {act: Graduate, backdrop: 'stage', title: '畢業', text: '謝謝大家一路以來的支持', props: {kind: 'star'}, closing: true},

    // 炎上搜查線
    'case-solved': {act: PressConference, backdrop: 'stage', title: '破案', text: '真兇現形，全場譁然'},
    'case-wrong': {act: PressConference, backdrop: 'stage', title: '指認錯誤', text: '抓錯人了，真兇還在某處偷笑', props: {solved: false}},
    'received-caught': {act: PressConference, backdrop: 'stage', title: '被揪出來了', text: '未來一天都會掛著「黑粉」稱號', props: {received: true}},
    'received-framed': {act: PressConference, backdrop: 'stage', title: '被冤枉了', text: '大家都很同情你', props: {received: true, solved: false}},
    'frame': {act: Frame, backdrop: 'storm', title: '嫁禍', text: '信上多了一個別人的印記'},
    'received-scapegoat': {act: Frame, backdrop: 'storm', title: '嫁禍成功', text: '大家都指向了別人', props: {done: true}},
    'testify': {act: Testify, backdrop: 'stage', title: '作證', text: '你為貼貼排除了一名嫌疑人'},
    'received-testified': {act: Testify, backdrop: 'stage', title: '貼貼作證', text: '少了一名嫌疑人，離真相更近了', props: {received: true}},
    'received-assist-solved': {act: Testify, backdrop: 'stage', title: '協助破案', text: '你的證詞派上用場了'},

    // 其他
    'debut': {act: Debut, backdrop: 'stage', title: '出道', text: '布幕拉開，屬於你的時刻開始了'},
    'rebirth': {act: Rebirth, backdrop: 'night', title: '轉生', text: '換個模樣，重新發光'},
    'unlock': {act: Unlock, backdrop: 'stage', title: '解鎖新偶像', text: '箱子裡好像有誰在動'},
    'signature': {act: Signature, backdrop: 'stage', title: '更新簽名檔', text: '簽得比上次更順手了'},
    'teetee': {act: Teetee, backdrop: 'day', title: '貼貼成立', text: '你們互相選擇了對方'},
    'teetee-waiting': {act: Teetee, backdrop: 'day', title: '設定貼貼', text: '等對方也把你設為貼貼', props: {paired: false}},
};

const ability_names = {
    popularity: '人氣',
    reputation: '名聲',
    current_vitality: '生命值',
    energy: '精力',
    resistance: '抗壓性',
    charm: '魅力'
};

/**
 * 比較前後能力，列出有變化的項目
 *
 * @param before
 * @param after
 * @param target 能力的擁有者，例如「對方」
 * @returns {{name: string, diff: number}[]}
 */
export function ability_changes(before, after, target = '') {
    return Object.keys(ability_names)
        .filter((key) => before[key] !== undefined && after[key] !== undefined && before[key] !== after[key])
        .map((key) => ({
            name: target + ability_names[key],
            diff: after[key] - before[key]
        }));
}
