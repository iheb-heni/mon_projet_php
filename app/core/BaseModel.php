<?php

namespace App\Core;

use PDO;
use PDOException;
use App\Helpers\Logger;

abstract class BaseModel
{
    protected static $db;
    protected static $table;
    protected $attributes = [];
    protected $fillable = [];

    public function __construct()
    {
        if (!self::$db) {
            // Use require (not require_once) so we get the returned config array even if the file
            // was already included earlier in the bootstrap. Using require_once here can return
            // a boolean when the file was previously loaded, causing array access warnings.
            $config = require __DIR__ . '/../config/config.php';

            // Allow environment (.env or server env) to override config values.
            // Use strict getenv checks so empty strings from .env are accepted as valid values.
            $dbHostEnv = getenv('DB_HOST');
            $dbNameEnv = getenv('DB_NAME');
            $dbUserEnv = getenv('DB_USER');
            $dbPassEnv = getenv('DB_PASS');

            $dbHost = $dbHostEnv !== false ? $dbHostEnv : ($config['db_host'] ?? '127.0.0.1');
            $dbName = $dbNameEnv !== false ? $dbNameEnv : ($config['db_name'] ?? '');
            $dbUser = $dbUserEnv !== false ? $dbUserEnv : ($config['db_user'] ?? 'root');
            $dbPass = $dbPassEnv !== false ? $dbPassEnv : ($config['db_pass'] ?? '');

            try {
                self::$db = new PDO(
                    "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
                    $dbUser,
                    $dbPass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                // Log full PDO error for diagnostics
                error_log("Erreur de connexion : " . $e->getMessage());

                // If running in development mode, rethrow the detailed message to help debugging
                $env = getenv('APP_ENV') ?: ($config['app_env'] ?? 'production');
                if (strtolower($env) === 'development') {
                    throw new \Exception("Erreur de connexion à la base de données: " . $e->getMessage());
                }

                // In production, keep the message generic
                throw new \Exception("Erreur de connexion à la base de données");
            }
        }
    }

    public function __get($name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set($name, $value)
    {
        if (in_array($name, $this->fillable)) {
            $this->attributes[$name] = $value;
        }
    }

    public static function find($id)
    {
        if (!self::$db) {
            // Ensure DB connection is initialized
            new static();
        }
        $stmt = self::$db->prepare("SELECT * FROM " . static::$table . " WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        if ($result) {
            $model = new static();
            $model->attributes = $result;
            return $model;
        }
        return null;
    }

    public static function all()
    {
        if (!self::$db) {
            new static();
        }
        $stmt = self::$db->query("SELECT * FROM " . static::$table);
        $rows = $stmt->fetchAll();
        return static::hydrateRows($rows);
    }

    public static function where($conditions, $params = [])
    {
        if (!self::$db) {
            new static();
        }
        $query = "SELECT * FROM " . static::$table . " WHERE " . $conditions;
        $stmt = self::$db->prepare($query);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        return static::hydrateRows($rows);
    }

    /**
     * Convert result rows (associative arrays) to model instances
     *
     * @param array $rows
     * @return array
     */
    protected static function hydrateRows(array $rows)
    {
        $models = [];
        foreach ($rows as $row) {
            $model = new static();
            $model->attributes = $row;
            $models[] = $model;
        }
        return $models;
    }

    public function save()
    {
        if (!empty($this->attributes['id'])) {
            return $this->update();
        }
        return $this->insert();
    }

    protected function insert()
    {
        $fields = array_keys($this->attributes);
        $placeholders = array_map(function ($field) {
            return ":$field";
        }, $fields);

        $query = "INSERT INTO " . static::$table . " 
                 (" . implode(', ', $fields) . ") 
                 VALUES (" . implode(', ', $placeholders) . ")";

        try {
            $stmt = self::$db->prepare($query);
            $stmt->execute($this->attributes);
            $this->attributes['id'] = self::$db->lastInsertId();
            return true;
        } catch (PDOException $e) {
            // Log through Logger if available, otherwise fallback to error_log
            try {
                Logger::getInstance()->error("Erreur d'insertion", ['error' => $e->getMessage(), 'query' => $query, 'params' => $this->attributes]);
            } catch (\Throwable $t) {
                error_log("Erreur d'insertion : " . $e->getMessage());
            }
            return false;
        }
    }

    protected function update()
    {
        $fields = array_map(function ($field) {
            return "$field = :$field";
        }, array_keys($this->attributes));

        $query = "UPDATE " . static::$table . " 
                 SET " . implode(', ', $fields) . " 
                 WHERE id = :id";

        try {
            $stmt = self::$db->prepare($query);
            return $stmt->execute($this->attributes);
        } catch (PDOException $e) {
            try {
                Logger::getInstance()->error("Erreur de mise à jour", ['error' => $e->getMessage(), 'query' => $query, 'params' => $this->attributes]);
            } catch (\Throwable $t) {
                error_log("Erreur de mise à jour : " . $e->getMessage());
            }
            return false;
        }
    }

    public function delete()
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        $query = "DELETE FROM " . static::$table . " WHERE id = :id";
        try {
            $stmt = self::$db->prepare($query);
            return $stmt->execute(['id' => $this->attributes['id']]);
        } catch (PDOException $e) {
            try {
                Logger::getInstance()->error("Erreur de suppression", ['error' => $e->getMessage(), 'query' => $query, 'id' => $this->attributes['id']]);
            } catch (\Throwable $t) {
                error_log("Erreur de suppression : " . $e->getMessage());
            }
            return false;
        }
    }

    protected function validate()
    {
        // À implémenter dans les classes enfants
        return true;
    }
}
