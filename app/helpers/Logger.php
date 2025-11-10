<?php
namespace App\Helpers;

class Logger {
    private static $instance = null;
    private $logFile;
    private $config;

    private function __construct() {
        $this->config = require __DIR__ . '/../config/config.php';
        $this->logFile = $this->config['log_path'] . '/app-' . date('Y-m-d') . '.log';
        
        // Créer le dossier de logs s'il n'existe pas
        if (!is_dir($this->config['log_path'])) {
            mkdir($this->config['log_path'], 0755, true);
        }
        
        // Rotation des logs
        $this->rotateLogFiles();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function debug($message, array $context = []) {
        $this->log('DEBUG', $message, $context);
    }

    public function info($message, array $context = []) {
        $this->log('INFO', $message, $context);
    }

    public function warning($message, array $context = []) {
        $this->log('WARNING', $message, $context);
    }

    public function error($message, array $context = []) {
        $this->log('ERROR', $message, $context);
    }

    private function log($level, $message, array $context = []) {
        // Vérifier le niveau de log configuré
        if (!$this->shouldLog($level)) {
            return;
        }

        $logEntry = [
            'datetime' => date('Y-m-d H:i:s'),
            'level' => $level,
            'message' => $this->interpolate($message, $context),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user' => $_SESSION['user_id'] ?? 'guest',
            'url' => $_SERVER['REQUEST_URI'] ?? 'unknown'
        ];

        $logLine = json_encode($logEntry) . PHP_EOL;

        file_put_contents($this->logFile, $logLine, FILE_APPEND | LOCK_EX);
    }

    private function interpolate($message, array $context = []) {
        $replace = [];
        foreach ($context as $key => $val) {
            if (!is_array($val) && (!is_object($val) || method_exists($val, '__toString'))) {
                $replace['{' . $key . '}'] = $val;
            }
        }
        return strtr($message, $replace);
    }

    private function shouldLog($level) {
        $levels = [
            'DEBUG' => 0,
            'INFO' => 1,
            'WARNING' => 2,
            'ERROR' => 3
        ];

        return $levels[$level] >= $levels[$this->config['log_level']];
    }

    private function rotateLogFiles() {
        $files = glob($this->config['log_path'] . '/app-*.log');
        $maxFiles = $this->config['log_max_files'];

        if (count($files) > $maxFiles) {
            usort($files, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });

            $filesToDelete = array_slice($files, 0, count($files) - $maxFiles);
            foreach ($filesToDelete as $file) {
                unlink($file);
            }
        }
    }
}