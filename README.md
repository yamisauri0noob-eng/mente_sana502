# MENTE SANA

## PLATAFORMA WEB PARA EL BIENESTAR EMOCIONAL Y EL REGISTRO DE EMOCIONES

### HECHA POR: HEYDI YAMILET RAMÍREZ GALLARDO DEL 502 DE PROGRAMACION

*BIENESTAR EMOCIONAL Y REGISTRO ANÓNIMO DE EMOCIONES* [video de salud mental](https://www.youtube.com/watch?v=Sk92EJURWNE)

![Mente Sana](https://st5.depositphotos.com/23152500/70426/v/450/depositphotos_704269582-stock-illustration-mental-health-infographic-diagram-chart.jpg)

### Funcionalidades principales:

- Apartado  sobre salud mental 
- Formulario anónimo para registrar emociones e intensidad
- consejos prácticos y recursos de ayuda 
### Flujo de uso del sistema:

1. Elegir una emoción y su nivel de intensidad
2. Enviar el formulario 
3. Revisar los consejos de autocuidado y las opciones de apoyo mostradas en la página.



## Fragmento de código en index.php

```bash
<?php
declare(strict_types=1);

/**
- Sirve para conectar el sistema con la base de datos usando PDO.
- Autora: Heydi Yamilet Ramírez Gallardo del 502 de programacion
 *
- @param string $servidorDireccion del servidor de base de datos
- @param string $base_datosSaludMental Nombre de la base de datos a usar
- @param PDO $conexionSaludMental Conexion lista para hacer consultas
 */

// Datos de la base de datos
$servidor = "localhost"; // Direccion del servidor
$usuario = "root"; // Usuario de la base de datos
$contrasena = ""; // Contrasena de acceso
$base_datosSaludMental = "mente_sana"; // Nombre de la base de datos

try {
    // Crea la conexion con la base de datos
    $conexionSaludMental = new PDO( // Guarda la conexion activa
        "mysql:host={$servidor};dbname={$base_datosSaludMental};charset=utf8mb4",
        $usuario,$contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) { // Obtiene el error si falla la conexion
    error_log($error->getMessage());
    http_response_code(500);
    exit("No se pudo conectar con la base de datos. Verifica que MySQL esté activo y que los datos sean correctos.");
}
```
