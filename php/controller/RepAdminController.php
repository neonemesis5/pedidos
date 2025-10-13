<?php

require_once __DIR__ . '/../model/RepAdminModel.php';
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../model/diariocajamodel.php';

class RepAdminController extends BaseController {
	private $repAdminModel;

	public function __construct() {
		$this->repAdminModel = new RepAdminModel();
	}

	/**
	 * Genera el reporte diario de caja para una fecha específica.
	 *
	 * @param string $fecha Fecha en formato 'YYYY-MM-DD'.
	 */
	public function getDiarioCaja($fecha) {
		if (!$fecha) 
			$this->errorResponse("La fecha es requerida.", 400);
		try {//aqui guardando los pedidos ocurridos en la fecha indicada
			$res = $this->repAdminModel->getPedidosFecha($fecha);
			$pedidos=[];
			foreach ($res as $p => $vp)
				$pedidos[$vp['id']] = [
					'ID'=>$vp['id'],
					'FULLNAME'=> $vp['nombre'].' '.$vp['apellido'],
					'TOTAL'=>$vp['total']
				];

			$dineroRecibido = [];
			$res = $this->repAdminModel->getDiarioCajaRecibido($fecha);
			foreach ($res as $r => $rv) {
				if(!isset($dineroRecibido[$rv['pedido_id']]))
					$dineroRecibido[$rv['pedido_id']]=[];
				$dineroRecibido[$rv['pedido_id']][$rv['moneda_id']]=[
					'monedaID'=>$rv['moneda_id'],
					'monto'=>$rv['monto'],
					'usuarioID'=>$rv['usuario_id']
				];
			}
			// $dinerosXmoneda=[];
			// foreach ($pedidos as $k => $v) {
			// 	$recibido = $dineroRecibido[$k];
			// 	$emp=[];
			// 	foreach ($recibido as $_k => $_v) {
					
			// 		if(!isset())
			// 		echo '<pre>';
			// 			print_r([
			// 				'k'=>$_k,
			// 				'v'=>$_v
			// 			]);
			// 		echo '</pre>';
			// 	}
			// }
			// echo '<pre>';
			// 	print_r($dineroRecibido);
			// echo '</pre>';
			
			$data=[];
			
			return $data;//$this->jsonResponse($data);
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}

	/**
	 * Genera el reporte de ventas diarias para una fecha y clase específica.
	 *
	 * @param string $fecha Fecha en formato 'YYYY-MM-DD'.
	 * @param string|null $clase Clase de pedido ('C', 'I', 'P', 'A'). Si es null, no se filtra por clase.
	 */
	public function getVentasDiaria($fecha, $clase = null) {
		if (!$fecha) {
			$this->errorResponse("La fecha es requerida.", 400);
		}

		try {
			$data = $this->repAdminModel->getVentasDiaria($fecha, $clase);
			//$this->jsonResponse($data);
			return $data;
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}
}
