<?php

namespace App\Models;

use App\Core\BaseModel;

class User extends BaseModel
{
    protected static $table = 'users';
    // Fields match the DB schema: no username column
    protected $fillable = ['email', 'password', 'role', 'active', 'last_login', 'created_at', 'updated_at'];

    public function setPassword($password)
    {
        // Use ARGON2ID when available, otherwise fall back to default
        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
        $this->attributes['password'] = password_hash($password, $algo);
    }

    public function verifyPassword($password)
    {
        return password_verify($password, $this->attributes['password']);
    }

    public function login()
    {
        if ($this->active && $this->verifyPassword($this->attributes['password'])) {
            $this->last_login = date('Y-m-d H:i:s');
            $this->save();
            return true;
        }
        return false;
    }

    public static function authenticate($email, $password)
    {
        $user = static::findByEmail($email);
        if ($user && $user->verifyPassword($password)) {
            $user->last_login = date('Y-m-d H:i:s');
            $user->save();
            return $user;
        }
        return null;
    }

    protected function validate()
    {
        // Ensure a valid email
        if (empty($this->attributes['email']) || !filter_var($this->attributes['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Email invalide");
        }

        // For new records, password is required
        if (!isset($this->attributes['id']) && empty($this->attributes['password'])) {
            throw new \Exception("Le mot de passe est requis");
        }

        // Vérifier si l'email existe déjà
        $existing = static::findByEmail($this->attributes['email']);
        if ($existing && (!isset($this->attributes['id']) || $existing->id !== $this->attributes['id'])) {
            throw new \Exception("Cet email est déjà utilisé");
        }

        return true;
    }

    public static function findByEmail($email)
    {
        $result = static::where('email = :email', ['email' => $email]);
        return $result ? $result[0] : null;
    }

    // No findByUsername: the DB schema doesn't include a username column

    public function updateProfile($data)
    {
        foreach ($this->fillable as $field) {
            if (isset($data[$field]) && $field !== 'password') {
                $this->$field = $data[$field];
            }
        }
        return $this->save();
    }
}
