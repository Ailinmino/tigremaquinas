<?php

namespace Dominio;

class Usuario
{
    public int $IDusuario;
    public string $NombreUsuario;
    public string $EmailUsuario;
    public string $PasswordHash;
    public int $Rol;
    public bool $Estado;
    public ?\DateTime $UltimoAcceso = null;
}