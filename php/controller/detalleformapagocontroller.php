<?php

require_once __DIR__ . '/../model/DetalleFormaPagoModel.php';
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../controller/diariocajacontroller.php';

class DetalleFormaPagoController extends BaseController {
    private $detalleFormaPagoModel;
    private $diariocaja=null;

    public function __construct() {
        parent::__construct(); // ✅ IMPORTANTE: Llama al constructor padre
        $this->detalleFormaPagoModel = new DetalleFormaPagoModel();
        $this->diariocaja = new DiarioCajaController();
    }

    /**
     * Obtiene todos los detalles de forma de pago con información asociada.
     */
    public function getAllDetallesFormaPago() {
        try {
            $detalles = $this->detalleFormaPagoModel->getAllDetallesFormaPago();
            $this->jsonResponse($detalles);
        } catch (Exception $e) {
            $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Obtiene detalles de forma de pago para un pedido específico con información asociada.
     *
     * @param int $pedido_id ID del pedido.
     */
    public function getDetallesByPedidoId($pedido_id) {
        if (!$pedido_id) {
            $this->errorResponse("El ID del pedido es requerido.", 400);
        }

        try {
            $detalles = $this->detalleFormaPagoModel->getDetallesByPedidoId($pedido_id);
            $this->jsonResponse($detalles);
        } catch (Exception $e) {
            $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Inserta un nuevo detalle de forma de pago.
     * @param array $data Datos del detalle de forma de pago.
     */
    public function addDetalleFormaPago($data) {
        try {
            // Validar que los datos requeridos estén presentes
            if (!isset($data['pedido_id'], $data['formapago_id'], $data['moneda_id'], $data['monto'], $data['status'])) {
                throw new Exception("Datos incompletos para el detalle de forma de pago.");
            }

            // Insertar los datos utilizando el modelo
            $this->detalleFormaPagoModel->addDetalleFormaPago($data);
        } catch (Exception $e) {
            throw new Exception("Error al agregar el detalle de forma de pago: " . $e->getMessage());
        }


        try{
            $this->diariocaja->insertRecord([
                'usuario_id' => $this->getSession('user_id'),//aqui esta fallando
                'moneda_id' => $data['moneda_id'],
                'pedido_id' => $data['pedido_id'], // revisar si es -1 
                'conceptoscaja_id' => 1100,//para ingresos por ventas
                // 'fecha' => null,
                'monto' => $data['monto'],
                'observacion' => '',
                'status' => 'A' // reg activo
            ]);
        }catch(Exception $e){
            throw new Exception('Error en insercion a Movimientos de Caja Diario '. $e->getMessage());
        }
    }
}
