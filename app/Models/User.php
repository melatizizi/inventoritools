<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'password_hint',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Generate password hint by showing some characters and masking others
     *
     * @param string $password
     * @return string
     */
    public static function generatePasswordHint($password)
    {
        $length = strlen($password);
        if ($length <= 2) {
            return str_repeat('*', $length);
        }

        $hint = '';
        $showPositions = [];

        // Show first character
        $showPositions[] = 0;

        // Show last character if length > 3
        if ($length > 3) {
            $showPositions[] = $length - 1;
        }

        // Show one character in the middle if length > 4
        if ($length > 4) {
            $middle = floor($length / 2);
            $showPositions[] = $middle;
        }

        // Show one more character if length > 6
        if ($length > 6) {
            $quarter = floor($length / 4);
            if (!in_array($quarter, $showPositions)) {
                $showPositions[] = $quarter;
            }
        }

        for ($i = 0; $i < $length; $i++) {
            if (in_array($i, $showPositions)) {
                $hint .= $password[$i];
            } else {
                $hint .= '*';
            }
        }

        return $hint;
    }
}
