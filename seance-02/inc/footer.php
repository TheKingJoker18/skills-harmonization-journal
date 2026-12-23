<div class="fixed-bottom text-center text-secondary">
  <footer>
    <p>© 2026 ITUniversity</p>
  </footer>
</div>
</body>

</html>

<script type="text/javascript">
  const themeSwitch = document.getElementById("themeSwitch");
  const themeText = document.getElementById("themeText");

  themeSwitch.addEventListener("change", function() {
    if (this.checked) {
      document.documentElement.setAttribute("data-bs-theme", "dark");
      themeText.textContent = "Sombre";
    } else {
      document.documentElement.setAttribute("data-bs-theme", "light");
      themeText.textContent = "Clair";
    }
  });
</script>