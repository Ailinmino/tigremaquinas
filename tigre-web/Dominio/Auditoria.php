<?php

namespace Dominio;

require_once __DIR__ . '/Enum/EstadoAuditoria.php';
require_once __DIR__ . '/Enum/AccionAuditoria.php';

use Dominio\Enum\EstadoAuditoria;
use Dominio\Enum\AccionAuditoria;

class Auditoria
{
    private int $IDauditoria;
    private Usuario $Usuario;
    private string $Entidad;
    private int $IDentidad;
    private AccionAuditoria $Accion;
    private EstadoAuditoria $Estado;
    private ?string $Comentario = null;
    private \DateTime $Fecha;
    private ?Usuario $Admin = null;
    private ?\DateTime $Resolucion = null;
    private ?array $DatosAnteriores = null;
    private ?array $DatosNuevos = null;

    //GET-SET ID AUDITORIA
    public function getIDauditoria():int
    {
        return $this->IDauditoria;
    }
    public function setIDauditoria(int $IDAuditoria):void
    {
        $this->IDauditoria = $IDAuditoria;
    }
    
    //GET-SET USUARIO
    public function getUsuario():Usuario
    {
        return $this->Usuario;
    }
    public function setUsuario(Usuario $Usuario):void
    {
        $this->Usuario = $Usuario;
    }
    
    //GET-SET ENTIDAD
    public function getEntidad():string
    {
        return $this->Entidad;
    }
    public function setEntidad(string $Entidad):void
    {
        $this->Entidad = $Entidad;
    }
    
    //GET-SET ID ENTIDAD
    public function getIDentidad():int
    {
        return $this->IDentidad;
    }
    public function setIDentidad(int $IDentidad):void
    {
        $this->IDentidad = $IDentidad;
    }
    
    //GET-SET ACCION
    public function getAccion():AccionAuditoria
    {
        return $this->Accion;
    }
    public function setAccion(AccionAuditoria $Accion):void
    {
        $this->Accion = $Accion;
    }

    //GET-SET ESTADO
    public function getEstado():EstadoAuditoria
    {
        return $this->Estado;
    }
    public function setEstado(EstadoAuditoria $Estado):void
    {
        $this->Estado = $Estado;
    }

    //GET-SET COMENTARIO
    public function getComentario():?string
    {
        return $this->Comentario;
    }
    public function setComentario(?string $Comentario):void
    {
        $this->Comentario = $Comentario;
    }

    //GET-SET FECHA
    public function getFecha():\DateTime
    {
        return $this->Fecha;
    }
    public function setFecha(\DateTime $Fecha):void
    {
        $this->Fecha = $Fecha;
    }

    //GET-SET ADMIN 
    public function getAdmin():?Usuario
    {
        return $this->Admin;
    }
    public function setAdmin(?Usuario $Admin):void
    {
        $this->Admin = $Admin;
    }

    //GET-SET RESOLUCION
    public function getResolucion():?\DateTime
    {
        return $this->Resolucion;
    }
    public function setResolucion(?\DateTime $Resolucion):void
    {
        $this->Resolucion = $Resolucion;
    }

    //GET-SET 
    public function getDatosAnteriores():?array
    {
        return $this->DatosAnteriores;
    }
    public function setDatosAnteriores(?array $DatosAnteriores):void
    {
        $this->DatosAnteriores = $DatosAnteriores;
    }
    
    //GET-SET 
    public function getDatosNuevos():?array
    {
        return $this->DatosNuevos;
    }   
    public function setDatosNuevos(?array $DatosNuevos):void
    {
        $this->DatosNuevos = $DatosNuevos;
    } 
}