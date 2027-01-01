<script>
    // 在畫面出現前套用選擇過的主題，預設為深色
    try {
        if (localStorage.dark_theme === 'false') document.body.classList.remove('dark');
    } catch (e) {
    }
</script>
