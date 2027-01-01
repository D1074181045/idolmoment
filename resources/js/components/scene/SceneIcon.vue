<template>
    <svg viewBox="0 0 24 24" class="scene-icon" aria-hidden="true">
        <path v-for="(shape, index) in icon" :key="index" :d="shape[1]" :fill="shape[0]"/>
    </svg>
</template>

<script>
const cream = '#fff5df', butter = '#ffd75e', pink = '#ffb3cf', rose = '#e8548a', plum = '#43275a', mint = '#a5f0d8', lilac = '#d9cfff';

// 每個圖示由數個 [顏色, 路徑] 疊成
const icons = {
    'live': [[plum, 'M12.5 9.5 15 12 6 21.5 3 18.5z'], [cream, 'M16 2a6 6 0 1 1 0 12 6 6 0 0 1 0-12z'], [pink, 'M10.2 6.5h11.6a6 6 0 0 1 0 3H10.2a6 6 0 0 1 0-3z']],
    'roast-live': [[rose, 'M12 1c2 5 8 7 8 14a8 8 0 0 1-16 0c0-4 3-5 3.5-9C10 7 11 5 12 1z'], [butter, 'M12 11c1 3 4 3.5 4 7a4 4 0 0 1-8 0c0-3 3-4 4-7z']],
    'do-good-things': [[mint, 'M11 12h2v11h-2zM12 21c-6 0-8-3-8-6 5 0 8 2 8 6zM12 21c6 0 8-3 8-6-5 0-8 2-8 6z'], [pink, 'M12 1a3 3 0 0 1 3 3 3 3 0 1 1 1 5.5 3 3 0 1 1-4 2.5 3 3 0 1 1-4-2.5A3 3 0 1 1 9 4a3 3 0 0 1 3-3z'], [butter, 'M12 5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z']],
    'go-to-sleep': [[butter, 'M11 3a10 10 0 1 0 11 12A9 9 0 0 1 11 3z'], [cream, 'M15 2h7v2l-4 4.5h4v2h-7v-2L19 4h-4z']],
    'meditation': [[lilac, 'M2 12c5-1 8 2 10 8-6 2-10-2-10-8zM22 12c-5-1-8 2-10 8 6 2 10-2 10-8z'], [pink, 'M12 3c5 5 5 12 0 17-5-5-5-12 0-17z']],
    'play-ordinary-game': [[cream, 'M7 6h10c4 0 6 4 6 9 0 4-4 5-6 1H7c-2 4-6 3-6-1 0-5 2-9 6-9z'], [plum, 'M7 8.5h2v2h2v2H9v2H7v-2H5v-2h2z'], [rose, 'M17 9a2.2 2.2 0 1 1 0 4.4A2.2 2.2 0 0 1 17 9z']],
    'play-tacit-game': [[pink, 'M11 21C0 13 0 3 7 3c2 0 4 1.5 4 3.5z'], [lilac, 'M13 21c11-8 11-18 4-18-2 0-4 1.5-4 3.5z']],
    'send-blade': [[cream, 'M1 5h22v15H1z'], [pink, 'M1 5h22L12 15z'], [plum, 'M12 10a3 3 0 1 1 0 6 3 3 0 0 1 0-6z']],
    'defame': [[cream, 'M1 9h5v7H1zM6 16h4l1 6H7z'], [pink, 'M6 9 18 2v21L6 16z'], [butter, 'M20 7.5l3-2v2.5l-3 1.5zM20 12h3.5v2H20zM20 16l3 1.5V20l-3-2z']],
    'endorse': [[plum, 'M7.5 13h4v10h-4z'], [butter, 'M7.5 2a2 2 0 0 1 4 0v11h-4z'], [cream, 'M17 3l1.5 3.5L22 8l-3.5 1.5L17 13l-1.5-3.5L12 8l3.5-1.5z']],
    'donate': [[cream, 'M3 12h18v11H3z'], [pink, 'M1.5 7h21v5h-21z'], [butter, 'M10.5 7h3v16h-3zM12 7C6 7 4 4 6 2s5 1 6 5zM12 7c6 0 8-3 6-5s-5 1-6 5z']]
};

export default {
    props: {
        name: {type: String, required: true}
    },
    computed: {
        icon: function () {
            return icons[this.name];
        }
    }
}
</script>

<style scoped>
.scene-icon {
    display: block;
    width: 30px;
    height: 30px;
    margin: 0 auto 4px;
    transition: transform .2s ease;
}

button:hover:not(:disabled) > .scene-icon {
    transform: translateY(-2px) scale(1.08);
}
</style>
