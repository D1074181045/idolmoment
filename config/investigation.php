<?php

return [
    // 每案嫌疑人數（含真兇），玩家不足時會減少
    'suspects' => 6,
    // 可以指認的時限（小時）
    'hours' => 24,
    // 是否在案件簿標出符合各條線索的嫌疑人，關閉後要自己比對
    'show_matches' => true,

    // 指認正確：被害人拿回損失的比例、獲得的名聲
    'recover_rate' => 0.5,
    'solved_reputation' => 1000,
    // 指認正確：真兇失去的名聲、掛上「黑粉」稱號的時間（小時）
    'culprit_reputation' => 3000,
    'black_fan_hours' => 24,

    // 指認錯誤：被害人失去的名聲、被冤枉的人獲得的人氣
    'wrong_reputation' => 2000,
    'framed_popularity' => 8000,

    // 嫁禍：偽造一條線索要花費的精力、被揪出來時額外失去的名聲
    'frame_energy' => 200,
    'frame_reputation' => 2000,

    // 貼貼作證後，破案時獲得的名聲
    'assist_reputation' => 500,

    // 同一組「指認者與被指認者」多久內只發一次名聲／人氣獎勵（小時），避免串通互刷
    'reward_interval' => 24
];
