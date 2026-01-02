<?php

namespace App\Models;

use App\Notifications\Auth\ResetPasswordNotification;
use App\Notifications\Auth\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\hasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/**
 * Modelo User. Representa a los usuarios en la base de datos.
 * Implementa MustVerifyEmail para obligar a verificar el correo.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * $fillable: Lista blanca de atributos que se pueden asignar masivamente.
     * Protege contra ataques de 'Mass Assignment' donde un hacker intenta inyectar campos extra.
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'document_type_id',
        'document_number',
        'city_id',
        'address',
        'phone_code_id',
        'phone',
        'email',
        'password',
        'status',
    ];

    /**
     * $hidden: Atributos que NUNCA deben enviarse en respuestas JSON (API) o arrays.
     * Vital para no exponer contraseñas hasheadas o tokens.
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * casts: Conversión automática de tipos de datos al leer de la BD.
     * 'hashed' asegura que al asignar un password, Laravel maneje el hash correctamente (en versiones nuevas).
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Método auxiliar para obtener las iniciales del usuario (Ej: Juan Perez -> JP).
     * Útil para avatares cuando no hay foto.
     */
    public function initials(): string
    {
        // Usa la utilidad Str de Laravel para manipulación segura de cadenas
        $first_name_initial = Str::of($this->first_name)
            ->explode(' ') // Separa por espacios
            ->take(1)      // Toma el primer nombre
            ->map(fn ($word) => Str::substr($word, 0, 1)) // Toma la primera letra
            ->implode('');

        $last_name_initial = Str::of($this->last_name)
            ->explode(' ')
            ->take(1)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');

        return $first_name_initial . $last_name_initial;
    }

    /**
     * Personalización del envío de correo de restablecimiento de contraseña.
     * Usamos nuestra propia notificación para controlar el diseño del email.
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Personalización del envío de verificación de email.
     * Detectamos si es un usuario recién creado para enviar un mensaje de "Bienvenida" vs "Verificación simple".
     */
    public function sendEmailVerificationNotification()
    {
        // wasRecentlyCreated es una propiedad mágica de Eloquent que indica si el modelo se acaba de insertar en este request.
        $this->notify(new VerifyEmailNotification($this->wasRecentlyCreated));
    }

    // --- RELACIONES (Eloquent) ---

    /**
     * Get the user's image.
     */
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    /**
     * Get the city that owns the user.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the document_type that owns the user.
     */
    public function document_type(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    /**
     * Get the phone_code that owns the user.
     */
    public function phone_code(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'phone_code_id');
    }

    /**
     * Get the posts for the user.
     */
    public function posts(): hasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }
}
