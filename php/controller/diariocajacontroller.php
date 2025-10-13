<?php

require_once __DIR__ . '/../model/diariocajamodel.php';
require_once __DIR__ . '/BaseController.php';

class DiarioCajaController extends BaseController
{
	private $diarioCajaModel;

	public function __construct()
	{
		parent::__construct(); // ✅ Importante
		$this->diarioCajaModel = new DiarioCajaModel();
	}

	/**
	 * Obtiene todos los registros del diario de caja.
	 */
	public function getAllDiarioCaja()
	{
		try {
			$registros = $this->diarioCajaModel->getAllDiarioCaja();
			$this->jsonResponse($registros);
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}

	/**
	 * Obtiene un registro por ID.
	 *
	 * @param int $id
	 */
	public function getDiarioCajaById($id)
	{
		if (!$id) {
			$this->errorResponse("El ID del registro es requerido.", 400);
		}

		try {
			$registro = $this->diarioCajaModel->getDiarioCajaById($id);
			if ($registro) {
				$this->jsonResponse($registro);
			} else {
				$this->errorResponse("Registro no encontrado.", 404);
			}
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}
	public function insertRecord($data = [])
	{
		if (!empty($data)) {
			try {
				$id = $this->diarioCajaModel->addDiarioCaja($data);
				if ($id) {
					return $id;
					//$this->jsonResponse(['id' => $id, 'message' => 'Registro creado correctamente.'], 201);
				} 
				// else {
				// 	$this->errorResponse("Error al crear el registro. Diario Caja controller", 500);
				// }
				
			} catch (Exception $e) {
				$this->errorResponse($e->getMessage(), 500);
			}
		}
		return false;
	}
	/**
	 * Crea un nuevo registro en el diario de caja.
	 */
	public function createDiarioCaja()
	{
		$input = json_decode(file_get_contents('php://input'), true);

		if (!$input) {
			$this->errorResponse("Datos JSON inválidos.", 400);
		}

		try {
			$id = $this->diarioCajaModel->addDiarioCaja($input);
			if ($id) {
				$this->jsonResponse(['id' => $id, 'message' => 'Registro creado correctamente.'], 201);
			} else {
				$this->errorResponse("Error al crear el registro.", 500);
			}
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}

	/**
	 * Actualiza un registro existente.
	 *
	 * @param int $id
	 */
	public function updateDiarioCaja($id)
	{
		$input = json_decode(file_get_contents('php://input'), true);

		if (!$input || !$id) {
			$this->errorResponse("Datos o ID inválidos.", 400);
		}

		try {
			$result = $this->diarioCajaModel->updateDiarioCaja($input, $id);
			if ($result) {
				$this->jsonResponse(['message' => 'Registro actualizado correctamente.']);
			} else {
				$this->errorResponse("Error al actualizar el registro.", 500);
			}
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}

	/**
	 * Elimina un registro.
	 *
	 * @param int $id
	 */
	public function deleteDiarioCaja($id)
	{
		if (!$id) {
			$this->errorResponse("El ID del registro es requerido.", 400);
		}

		try {
			$result = $this->diarioCajaModel->deleteDiarioCaja($id);
			if ($result) {
				$this->jsonResponse(['message' => 'Registro eliminado correctamente.']);
			} else {
				$this->errorResponse("Error al eliminar el registro.", 500);
			}
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}

	/**
	 * Obtiene registros filtrados por usuario, moneda, fecha o status.
	 */
	public function getDiarioCajaFiltrados()
	{
		$usuario_id = $_GET['usuario_id'] ?? null;
		$moneda_id = $_GET['moneda_id'] ?? null;
		$pedido_id =$_GET['pedido_id'] ?? null;
		$fecha = $_GET['fecha'] ?? null;

		if(!is_null($moneda_id)) $params['moneda_id'] = $moneda_id;
		if(!is_null($pedido_id)) $params['pedido_id'] = $pedido_id;
		if(!is_null($fecha)) $params['fecha'] = $fecha;
		try {
			$registros = $this->diarioCajaModel->getDiarioCajaByFilters($usuario_id, $params);
			$this->jsonResponse($registros);
		} catch (Exception $e) {
			$this->errorResponse($e->getMessage(), 500);
		}
	}
}
