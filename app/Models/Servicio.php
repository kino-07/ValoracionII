<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servicio extends Model
{
    /**
     * Los atributos que se pueden asignar de forma masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion_estimada',
        'estado',
        'user_id',
    ];

    /**
     * Un servicio pertenece al usuario que lo registró.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
