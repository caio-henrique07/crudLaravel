<footer class="footer">
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> <strong>Projeto Cursos</strong>. Todos os direitos reservados.</p>
    </div>
</footer>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mobileMenu');
        if(menu) menu.classList.toggle('open');
    }
</script>