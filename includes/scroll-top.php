<?php /* Schaltfläche zum Zurückspringen an den Seitenanfang. */ ?><button id="scrollTopBtn" onclick="scrollToTop()"
    style="
        display: none;
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 999;
        width: 45px;
        height: 45px;
        border: none;
        border-radius: 50%;
        background: #244b3c;
        color: white;
        font-size: 22px;
        cursor: pointer;
    ">
    ↑
</button>

<script>
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    window.onscroll = function () {
        if (window.scrollY > 200) {
            scrollTopBtn.style.display = "block";
        } else {
            scrollTopBtn.style.display = "none";
        }
    };

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }
</script>