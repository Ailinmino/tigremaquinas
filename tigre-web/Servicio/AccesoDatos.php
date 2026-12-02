<?php

namespace Servicio;

use PDO;
use PDOStatement;

class AccesoDatos
{
    //variables de conexion genericas
    private ?PDO $conexion = null;
    private ?PDOStatement $comando = null;
    private ?PDOStatement $lector = null;
    private array $parametros = [];

    //constructor de la conexion
    public function __construct()
    {
        $config = require __DIR__ . '/database.local.php';

        $dsn = "mysql:host={$config['host']};"
             . "port={$config['port']};"
             . "dbname={$config['database']};"
             . "charset={$config['charset']}";

        $this->conexion = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    
    //escritura de colsultas
    public function setConsulta(string $consulta): void
    {
        if ($this->lector !== null) {
            $this->lector->closeCursor();
            $this->lector = null;
        }

        $this->parametros = [];
        $this->comando = $this->conexion->prepare($consulta);
    }

    //lectura de archivo
    public function ejecutarLectura(): void
    {
        $this->comando->execute($this->parametros);
        $this->lector = $this->comando;
    }

    //escritura de parametros de consulta
    public function setParametro(string $nombre, mixed $valor): void
    {
        $this->parametros[$nombre] = $valor;
    }

    
    public function getLector(): ?PDOStatement
    {
        return $this->lector;
    }

    public function ejecutarAccion(): int
    {
        $this->comando->execute($this->parametros);

        return $this->comando->rowCount();
    }

    public function ejecutarEscalar(): int
    {
        $this->comando->execute($this->parametros);

        $resultado = $this->comando->fetchColumn();

        $this->comando->closeCursor();

        return (int) $resultado;
    }

    public function cerrarConexion(): void
    {
        $this->lector = null;
        $this->comando = null;
        $this->parametros = [];
        $this->conexion = null;
    }

    //TRANSACCIONES
    public function iniciarTransaccion(): void
    {
        $this->conexion->beginTransaction();
    }

    public function confirmarTransaccion(): void
    {
        $this->conexion->commit();
    }

    public function cancelarTransaccion(): void
    {
        if ($this->conexion->inTransaction()) {
            $this->conexion->rollBack();
        }
    }

    //LIMPIEZA DE PARAMETROS
    public function limpiarParametros(): void
    {
        $this->parametros = [];
    }
}