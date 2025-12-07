<?php
session_start();
session_unset();
session_destroy();
echo "Sesiones eliminadas. Ahora vuelve a iniciar sesión.";
