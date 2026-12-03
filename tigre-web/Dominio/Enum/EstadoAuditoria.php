<?php

namespace Dominio\Enum;

enum EstadoAuditoria: int
{
    case Pendiente = 0;
    case Aprobado = 1;
    case Rechazado = 2;
}