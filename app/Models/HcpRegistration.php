<?php

namespace App\Models;

use Database\Factories\HcpRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $hospital
 * @property string $scfhs_number
 * @property string $phone_number
 * @property string $email
 * @property Carbon $confirmed_at
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'first_name',
    'last_name',
    'hospital',
    'scfhs_number',
    'phone_number',
    'email',
    'confirmed_at',
    'ip_address',
    'user_agent',
])]
class HcpRegistration extends Model
{
    /** @use HasFactory<HcpRegistrationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'confirmed_at' => 'datetime',
        ];
    }
}
