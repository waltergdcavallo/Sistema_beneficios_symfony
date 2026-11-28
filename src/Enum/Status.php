<?php 

namespace App\Enum;

enum Status: string
{
    case ACTIVO = 'ACTIVO';
    case PENDIENTE = 'PENDIENTE';
    case TERMINADO = 'TERMINADO';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVO => 'Activo',
            self::PENDIENTE => 'Pendiente',
            self::TERMINADO => 'Terminado',
        };
    }

    public static function choices(): array
    {
        return [
            'Activo' => self::ACTIVO->value,
            'Pendiente' => self::PENDIENTE->value,
            'Terminado' => self::TERMINADO->value,
        ];
    }
}