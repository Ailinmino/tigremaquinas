<?php

namespace Dominio;

class Auditoria
{
    public int $IDauditoria;
    public Usuario $Usuario;
    public string $Entidad;
    public int $IDentidad;
    public int $Accion;
    public int $Estado;
    public ?string $Comentario = null;
    public \DateTime $Fecha;
    public ?Usuario $Admin = null;
    public ?\DateTime $Resolucion = null;
    public ?array $DatosAnteriores = null;
    public ?array $DatosNuevos = null;
}