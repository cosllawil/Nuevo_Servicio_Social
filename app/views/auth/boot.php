<!-- =========================================================
     LOADER (Pantalla / fondo de carga)
     =========================================================
     - Contenedor principal con fondo (overlay)
     - Se muestra mientras carga contenido o se procesa algo
     - Se puede ocultar dinámicamente con JS
-->
<div class="loader_bg" id="loaderBg">
    
    <!-- 
         Animación del loader
         (normalmente estilizado con CSS: spinner, círculo, etc.)
    -->
    <div class="loader"></div>

</div>

<!-- =========================================================
     CONTENEDOR DE RESULTADO
     =========================================================
     - Espacio dinámico para mostrar contenido cargado
     - Puede llenarse vía AJAX, fetch o manipulación DOM
-->
<div id="resultado"></div>
