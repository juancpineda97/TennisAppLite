<?php

namespace App\Utils;

use Exception;
use Illuminate\Support\Facades\Log;

class Funciones
{
		/**
     * Actualizar o agregar una variable en el archivo .env
     *
     * @param string $key
     * @param string $value
     */
    public static function updateEnvFile($key, $value)
    {
        try {
            $envFilePath = app()->environmentFilePath();
            $envContent = file_get_contents($envFilePath);

            if ($envContent === false) {
                throw new Exception("No se pudo leer el archivo .env");
            }

            if (strpos($envContent, "$key=") !== false) {
                // La variable ya existe, sobrescribirla
                $envContent = preg_replace("/^$key=.*$/m", "$key=$value", $envContent);
            } else {
                // La variable no existe, agregarla
                $envContent .= PHP_EOL . "$key=$value";
            }

            if (file_put_contents($envFilePath, $envContent) === false) {
                throw new Exception("No se pudo escribir en el archivo .env");
            }

            return true;
        } catch (Exception $e) {
            Log::error("Error actualizando el archivo .env: " . $e->getMessage());
            return $e->getMessage();
        }
    }
}
