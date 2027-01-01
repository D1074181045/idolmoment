<template>
    <svg class="auth-mascots" viewBox="0 0 200 104" aria-hidden="true">
        <g transform="translate(58 48)"><Mascot kind="star" mood="joy" arms="wave"/></g>
        <g transform="translate(144 48)"><Mascot kind="moon" arms="up"/></g>
    </svg>
</template>

<script>
import Mascot from "./scene/Mascot";

export default {
    components: {
        Mascot
    }
}
</script>

<style scoped>
.auth-mascots {
    display: block;
    width: 200px;
    max-width: 60%;
    margin: 4px auto -7px;
}
</style>
