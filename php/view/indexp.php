<?php
session_start();
if (!isset($_SESSION['user_id'])) {
	header("Location: /pedidos/php/view/login.php");
	exit;
}
require_once __DIR__ . '/../controller/FormaPagoController.php';
require_once __DIR__ . '/../controller/PedidoController.php';
require_once __DIR__ . '/../controller/TasaController.php';

$pedidoId = 100;//isset($_GET['pedido_id']) ? intval($_GET['pedido_id']) : null;
if (!$pedidoId) {
	die("ID del pedido no proporcionado.");
}

$formaPagoController = new FormaPagoController();
$tasaController = new TasaController();
$pedidoController = new PedidoController();

try {
	// Obtener formas de pago y tasas
	$formasPago = $formaPagoController->getAllFormasPagoArray();
	$tasas = $tasaController->getCurrentRates2();
	$AMT_Pedido = $pedidoController->getMontoTotalByID($pedidoId) ?? 0;

	// Asignar tasas de cambio
	$tasaUSD_COP = $tasas['USD_COP'] ?? 1;
	$tasaCOP_BSS = $tasas['COP_BSS'] ?? 1;
	$tasaUSD_BSS = $tasas['USD_BSS'] ?? 1;
	
} catch (Exception $e) {
	die("Error al cargar datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sistema de Pagos Multimoneda</title>
	<style>
		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}
		
		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			display: flex;
			justify-content: center;
			align-items: center;
			min-height: 100vh;
			background-color: #f5f7f9;
			padding: 20px;
			margin: 0;
		}
		#extras{
			text-align: center;
			background-color: yellowgreen;
		}
		#button{
			text-align: center;
			padding: 5px 0px;
		}
		#guardarPago{
			height: 50px;
			width: 200px;
			font-weight: bold;
			font-size: 20px;
		}
		#extras > label{
			padding: 0 20px;
		}
		.container {
			width: 100%;
			max-width: 800px;
			background-color: #ffffff;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
			border-radius: 10px;
			overflow: hidden;
		}
		
		.header {
			background-color: #2c3e50;
			color: white;
			/* padding: 20px; */
			text-align: center;
		}
		
		.payment-table {
			width: 100%;
			border-collapse: collapse;
		}
		
		.payment-table th {
			background-color: #3498db;
			color: white;
			font-weight: 600;
			text-transform: uppercase;
			font-size: 14px;
		}
		
		.payment-table th, 
		.payment-table td {
			border: 1px solid #ddd;
			padding: 8px 15px;
			text-align: center;
		}
		
		.payment-table tr:nth-child(even) {
			background-color: #f8f9fa;
		}
		
		.payment-table tr:hover {
			background-color: #f1f4f7;
		}
		
		.currency-header {
			background-color: #2980b9;
		}
		
		.section-divider {
			background-color: #eef2f5;
			height: 4px;
		}
		
		.input-field {
			width: 100%;
			padding: 8px 10px;
			border: 1px solid #ddd;
			border-radius: 4px;
			text-align: right;
			font-size: 14px;
			transition: border-color 0.3s;
		}
		
		.input-field:focus {
			outline: none;
			border-color: #3498db;
			box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
		}
		.input-field.error {
			border-color: #e74c3c;
			box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.2);
		}
		
		.total-row {
			font-weight: bold;
			background-color: #eef7ff !important;
		}
		
		.summary-row {
			background-color: #f9f9f9 !important;
		}
		
		.method-name {
			text-align: left;
			font-weight: 500;
		}
		
		.calc-button {
			background-color: #2ecc71;
			color: white;
			border: none;
			padding: 10px 15px;
			border-radius: 4px;
			cursor: pointer;
			font-weight: bold;
			margin-top: 15px;
			width: 100%;
			transition: background-color 0.3s;
		}
		
		.calc-button:hover {
			background-color: #27ae60;
		}

		.positive {
			color: #27ae60;
		}
		
		.negative {
			color: #e74c3c;
		}
		
		.alert {
			padding: 10px;
			margin: 10px 0;
			border-radius: 4px;
			text-align: center;
			display: none;
		}
		
		.alert-success {
			background-color: #d4edda;
			color: #155724;
			border: 1px solid #c3e6cb;
		}
		
		.alert-error {
			background-color: #f8d7da;
			color: #721c24;
			border: 1px solid #f5c6cb;
		}
		
		@media (max-width: 600px) {
			.payment-table {
				font-size: 14px;
			}
			
			.payment-table th, 
			.payment-table td {
				padding: 8px 10px;
			}
			
			.input-field {
				padding: 6px 8px;
			}
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="header">
			<h2>Registrar Formas de Pago</h2>
			<h3>Pedido NRO: <?php echo htmlspecialchars($pedidoId); ?></h3>
		</div>

		<div id="alertBox" class="alert"></div>

		<table class="payment-table">
			<tr>
				<th>Total a Pagar</th>
				<th><?php echo number_format($AMT_Pedido / $tasaUSD_COP,2,',','.');?></th>
				<th><?php echo number_format($AMT_Pedido,2,',','.') ?></th>
				<th><?php echo number_format($AMT_Pedido / $tasaUSD_COP * $tasaUSD_BSS,2,',','.');?></th>
			</tr>
			<tr class="section-divider"><td colspan="4"></td></tr>
			<tr>
				<th>Forma de Pago</th>
				<th class="currency-header">BSS</th>
				<th class="currency-header">COP</th>
				<th class="currency-header">USD</th>
			</tr>
			<tr class="section-divider"><td colspan="4"></td></tr>
			
			<tr>
				<td class="method-name">Efectivo</td>
				<td><input type="number" class="input-field" id="efectivo-bss" placeholder="0,00" min="0" step="0.01" data-forma-id="1" data-moneda="BSS"></td>
				<td><input type="number" class="input-field" id="efectivo-cop" placeholder="0,00" min="0" step="0.01" data-forma-id="1" data-moneda="COP"></td>
				<td><input type="number" class="input-field" id="efectivo-usd" placeholder="0,00" min="0" step="0.01" data-forma-id="1" data-moneda="USD"></td>
			</tr>
			
			<tr>
				<td class="method-name">Pago Móvil - NEQUI</td>
				<td><input type="number" class="input-field" id="pagomovil-bss" placeholder="0,00" min="0" step="0.01" data-forma-id="2" data-moneda="BSS"></td>
				<td><input type="number" class="input-field" id="pagomovil-cop" placeholder="0,00" min="0" step="0.01" data-forma-id="2" data-moneda="COP"></td>
				<td>&nbsp;</td>
			</tr>
			
			<tr>
				<td class="method-name">Zelle</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td><input type="number" class="input-field" id="zelle-usd" placeholder="0,00" min="0" step="0.01" data-forma-id="3" data-moneda="USD"></td>
			</tr>
			
			<tr>
				<td class="method-name">Binance</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td><input type="number" class="input-field" id="binance-usd" placeholder="0,00" min="0" step="0.01" data-forma-id="4" data-moneda="USD"></td>
			</tr>
			
			<tr>
				<td class="method-name">BanColombia</td>
				<td>&nbsp;</td>
				<td><input type="number" class="input-field" id="bancolombia-cop" placeholder="0,00" min="0" step="0.01" data-forma-id="5" data-moneda="COP"></td>
				<td>&nbsp;</td>
			</tr>
			
			<tr class="section-divider"><td colspan="4"></td></tr>
			
			<tr class="total-row">
				<td>Total Recibido</td>
				<td id="total-bss">0,00</td>
				<td id="total-cop">0,00</td>
				<td id="total-usd">0,00</td>
			</tr>
			
			<tr class="section-divider"><td colspan="4"></td></tr>
			
			<tr class="summary-row">
				<td>Total Pedido COP</td>
				<td id="total-pedido-cop">0,00</td>
				<td colspan="2"></td>
			</tr>
			
			<tr class="summary-row">
				<td>Restante o Sobrante</td>
				<td id="restanteCOP">0,00</td>
				<td colspan="2"></td>
			</tr>
		</table>
		<div id="extras">
			<label><input type="checkbox" id="pendienteCobrar"> Pendiente x Cobrar Cliente</label>
			<label><input type="checkbox" id="valeEmpleados"> Vale Empleados</label>
			<label><input type="checkbox" id="organismos"> Organismos</label>
		</div>
		<div id="button">
			<button id="guardarPago">Guardar Pago</button>
		</div>
	</div>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const btn = document.querySelector('#guardarPago');
			btn.disabled = true;
			const pendienteCobrar = document.querySelector("#pendienteCobrar");
			const valeEmpleados = document.querySelector("#valeEmpleados");
			const organismos = document.querySelector("#organismos");
			const checks = [pendienteCobrar, valeEmpleados, organismos];

			const tasaUSD_COP = <?php echo $tasaUSD_COP; ?>;
			const tasaCOP_BSS = <?php echo $tasaCOP_BSS; ?>;
			const tasaUSD_BSS = <?php echo $tasaUSD_BSS; ?>;
			const totalPedidoCOP = <?php echo $AMT_Pedido; ?>;
			const pedidoId = <?php echo $pedidoId; ?>;

			const totalPedido = document.querySelector('#total-pedido-cop');
			totalPedido.textContent = totalPedidoCOP.toFixed(2);//
			const formato = new Intl.NumberFormat('es-ES', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			});
			totalPedido.textContent = formato.format(totalPedidoCOP);

			const restante = document.querySelector('#restanteCOP');
			restante.textContent = totalPedidoCOP.toFixed(2);

			const totalesText =  [document.querySelector('#total-bss'), document.querySelector('#total-cop'), document.querySelector('#total-usd')];
			const totalesNum = { bss: 0, cop: 0, usd: 0 };

			const inputs = document.querySelectorAll(
				'#efectivo-bss, #pagomovil-bss, #efectivo-cop, #pagomovil-cop, #bancolombia-cop, #efectivo-usd, #zelle-usd, #binance-usd'
			);

			if (inputs.length > 0) {
				inputs.forEach(input => {
					input.addEventListener('input', calcTotal);
				});
			}
			let restanteCOP = totalPedidoCOP;
			function calcTotal() {
				totalesNum.bss = 0;
				totalesNum.cop = 0;
				totalesNum.usd = 0;

				inputs.forEach(input => {
					const valorNumerico = parseFloat(input.value) || 0;
					const moneda = input.dataset.moneda.toLowerCase();
					if (totalesNum.hasOwnProperty(moneda)) {
						totalesNum[moneda] += valorNumerico;
					}
				});
				// console.log(totalesNum.bss , totalesNum.cop , totalesNum.usd);
				totalesText[0].textContent = formato.format(totalesNum.bss);
				totalesText[1].textContent = formato.format(totalesNum.cop);
				totalesText[2].textContent = formato.format(totalesNum.usd);
				restanteCOP = totalPedidoCOP - ((totalesNum.bss / tasaUSD_BSS * tasaUSD_COP )+ totalesNum.cop + (totalesNum.usd * tasaUSD_COP));
				restante.textContent = formato.format(restanteCOP);
				if(restanteCOP == totalPedidoCOP){
					checks.forEach(c => c.disabled = false);
					btn.disabled = true;
				}else{
					checks.forEach(c => c.disabled = true);
					if(restanteCOP > 0 ) {
						restante.style.color = 'red';
						btn.disabled = true;
					}else{
						restante.style.color = 'green';
						btn.disabled = false;
					}
				}
			}

			checks.forEach(checkbox => {
				if (checkbox) {
					checkbox.addEventListener('change', (event) => {
						btn.disabled = !event.target.checked;
					});
				}
			});

			btn.addEventListener("click", () => {
				const pagos = Array.from(inputs)
					.map(input => ({
						forma_pago_id: parseInt(input.dataset.formaId),
						moneda: input.dataset.moneda,
						monto: parseFloat(input.value) || 0,
					}))
					.filter(p => p.monto > 0); // ✅ solo enviar pagos válidos

				const data = {
					pedido_id: pedidoId,
					pagos,
					pendienteCobrar: pendienteCobrar.checked,
					valeEmpleados: valeEmpleados.checked,
					organismos: organismos.checked
				};

				console.log("Datos enviados:", data);

				fetch("registrar_pago.php", {
						method: "POST",
						headers: { "Content-Type": "application/json" },
						body: JSON.stringify(data),
					})
					.then(response => response.json())
					.then(result => {
						if (result.success) {
							alert("Pago registrado correctamente");
							window.location.href = "../../index.php";
						} else {
							alert("Error al registrar el pago: " + result.message);
						}
					})
					.catch(error => {
						console.error("Error:", error);
						alert("Hubo un error al procesar el pago.");
					});
			});
		});
	</script>
</body>
</html>
