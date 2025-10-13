<?php

require_once __DIR__ . '/BaseModel.php';

class DiarioCajaModel extends BaseModel
{
	private $table = 'diario_caja';

	/**
	 * Obtiene todos los registros del diario de caja.
	 *
	 * @return array Lista de registros.
	 */
	public function getAllDiarioCaja()
	{
		return $this->getAll($this->table);
	}

	/**
	 * Obtiene un registro del diario de caja por su ID.
	 *
	 * @param int $id ID del registro.
	 * @return array|false Registro encontrado o false si no existe.
	 */
	public function getDiarioCajaById($id)
	{
		return $this->getById($this->table, $id);
	}

	/**
	 * Inserta un nuevo registro en el diario de caja.
	 *
	 * @param array $data Datos del registro.
	 * @return bool|int ID del registro insertado o false en caso de error.
	 */
	public function addDiarioCaja($data)
	{
		$columns = implode(", ", array_keys($data));
		$placeholders = ":" . implode(", :", array_keys($data));
		$sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

		try {
			$stmt = $this->db->getConnection()->prepare($sql);
			$result = $stmt->execute($data);

			if ($result) {
				return $this->db->getConnection()->lastInsertId();
			}

			return false;
		} catch (PDOException $e) {
			throw new Exception("Error al insertar en diario_caja: " . $e->getMessage());
		}
	}

	/**
	 * Actualiza un registro del diario de caja.
	 *
	 * @param array $data Datos a actualizar.
	 * @param int $id ID del registro.
	 * @return bool Resultado de la operación.
	 */
	public function updateDiarioCaja($data, $id)
	{
		return $this->update($this->table, $data, $id);
	}

	/**
	 * Elimina un registro del diario de caja.
	 *
	 * @param int $id ID del registro.
	 * @return bool Resultado de la operación.
	 */
	public function deleteDiarioCaja($id)
	{
		return $this->delete($this->table, $id);
	}

	/**
	 * Obtiene registros del diario de caja con filtros opcionales.
	 *
	 * @param int|null $usuario_id
	 * @param int|null $moneda_id
	 * @param string|null $fecha
	 * @param string|null $status
	 * @return array
	 */
	public function getDiarioCajaByFilters($usuario_id = null,$params =[],$status = 'A')
	{
		$whereClause = '1=1';
		$params = ['A'];

		if (!is_null($usuario_id)) {
			$whereClause .= ' AND usuario_id = ?';
			$params[] = $usuario_id;
		}
		if(isset($params['moneda_id'])){
			$whereClause .= ' AND moneda_id = ?';
			$params[] = $params['moneda_id'];
		}
		if(isset($params['pedido_id'])){
			$whereClause .= ' AND pedido_id = ?';
			$params[] = $params['pedido_id'];
		}
		if(isset($params['fecha'])){
			$whereClause .= ' AND fecha::date = ?';
			$params[] = $params['fecha'];
		}

		if (!is_null($status) && $status != 'A') {
			$whereClause .= ' AND status = ?';
			$params[0] = $status;
		}

		$sql = "SELECT * FROM {$this->table} WHERE $whereClause ORDER BY fecha DESC";
		return $this->customQuery($sql, $params);
	}
}