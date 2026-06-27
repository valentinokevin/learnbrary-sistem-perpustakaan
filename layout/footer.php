    </main>
</div>
<script>
(function () {
    var btn = document.getElementById("btnMenu");
    var menu = document.getElementById("sidebarMenu");
    var overlay = document.getElementById("sidebarOverlay");
    if (!btn) return;

    btn.addEventListener("click", function () {
        menu.classList.add("open");
        overlay.classList.add("open");
    });
    overlay.addEventListener("click", function () {
        menu.classList.remove("open");
        overlay.classList.remove("open");
    });
})();
</script>
</body>
</html>