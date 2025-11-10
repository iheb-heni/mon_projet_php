<?php
namespace App\Core;

class Autoloader {
    public static function register() {
        spl_autoload_register(function ($class) {
            // Vérifier si la classe commence par le namespace App
            if (strpos($class, 'App\\') !== 0) {
                return false;
            }

            try {
                // Convertir le namespace en chemin de fichier
                $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
                
                // Supprimer "App\" du début du chemin
                $class = str_replace('App' . DIRECTORY_SEPARATOR, '', $class);
                
                // Chemin vers le dossier racine de l'application
                $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR;
                
                // Chemin complet du fichier
                $file = $baseDir . $class . '.php';
                
                // Debug log
                if (!file_exists($file)) {
                    error_log("Autoloader: File not found - " . $file);
                    return false;
                }
                
                require_once $file;
                
                // Vérifier si la classe existe après le chargement
                $fullClassName = 'App\\' . str_replace('/', '\\', $class);
                if (!class_exists($fullClassName) && 
                    !interface_exists($fullClassName) && 
                    !trait_exists($fullClassName)) {
                    error_log("Autoloader: Class not found after loading file - " . $class);
                    return false;
                }
                
                return true;
            } catch (\Exception $e) {
                error_log("Autoloader error: " . $e->getMessage());
                return false;
            }
        });
    }
}