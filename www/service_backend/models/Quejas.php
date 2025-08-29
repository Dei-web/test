
<?php
class Queja
{
    private $id_queja;
    private $tipo;
    private $asunto;
    private $estado;
    private $fecha_creacion;
    private $id_usuario;

    public function __construct($id_queja = '', $tipo = '', $asunto = '', $estado = 'Nuevo', $fecha_creacion = '', $id_usuario = '')
    {
        $this->id_queja = $id_queja;
        $this->tipo = $tipo;
        $this->asunto = $asunto;
        $this->estado = $estado;
        $this->fecha_creacion = $fecha_creacion ?? date('Y-m-d H:i:s'); // si no viene, pone la fecha actual
        $this->id_usuario = $id_usuario;
    }

    public function getId()
    {
        return $this->id_queja;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getAsunto()
    {
        return $this->asunto;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getFechaCreacion()
    {
        return $this->fecha_creacion;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function setAsunto($asunto)
    {
        $this->asunto = $asunto;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function setFechaCreacion($fecha)
    {
        $this->fecha_creacion = $fecha;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }
}
