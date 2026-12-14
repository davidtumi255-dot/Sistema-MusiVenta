    </main>
</div>

<script>
    // Mostrar / ocultar el menú lateral
    document.getElementById('btn-menu').addEventListener('click', function () {
        var movil = window.matchMedia('(max-width: 900px)').matches;
        document.body.classList.toggle(movil ? 'menu-abierto' : 'menu-cerrado');
    });

    // Abrir / cerrar cada módulo del menú
    document.querySelectorAll('.menu-grupo > .menu-cab').forEach(function (boton) {
        boton.addEventListener('click', function () {
            boton.parentElement.classList.toggle('abierto');
        });
    });
</script>
</body>
</html>
