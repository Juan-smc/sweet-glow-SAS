<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturación | Sweet Glow</title>
    <link rel="stylesheet" href="factura agregar.css">
</head>
<body>
<header>
    <div class="header-content">
        <div><img src="imagenes/logo.png" alt="Logo de Sweet Glow" width="100"></div>
        <div><h1>FACTURACIÓN</h1></div>
        <nav>
            <ul>
                <li><a href="user.php">Perfil</a></li>
                <li><a href="Inventario.php">Inventario</a></li>
                <li><a href="facturacion.php">Facturación</a></li>
                <li><a href="index.php">Salir</a></li>
            </ul>
        </nav>
    </div>
</header>
<form class="factura" id="factura" onsubmit="return false">
  <aside class="lateral"><span></span></aside>
  <div class="cuerpo">
    <section class="encabezado">
      <div class="logo"><div><img src="imagenes/logo.png" alt="Logo de la empresa"></div></div>
      <div class="empresa">
        <h1>SWEET GLOW S.A.S</h1>
        <div class="fila"><label>Ciudad:</label><input name="emp_ciudad" value="BOGOTÁ D.C."></div>
        <div class="fila"><label>Dirección:</label><input name="emp_dir" value="AV V/cio, TV 63 Cr 66-67d-71"></div>
        <div class="fila"><label>Teléfono:</label><input name="emp_tel" value="7657841"></div>
        <div class="fila"><label>Celular:</label><input name="emp_cel" value="3175467702"></div>
        <div class="fila"><label>Correo:</label><input name="emp_mail" type="email" value="sweetglow@gmail.com"></div>
      </div>
      <div class="titulo">
        <h2>FACTURA ELECTRÓNICA DE VENTA</h2>
        <div class="datos">
          <label>No.</label><input name="numero" value="00001" class="num" readonly>
          <label class="rojo">NIT</label><label class="rojo">DV</label>
          <span class="nit">800.318.460</span><span class="nit">0</span>
        </div>
      </div>
    </section>
    <section class="resolucion">
      <div class="centro">
        <div>49. RESPONSABLES DE IVA</div>
        <div>RESOLUCIÓN DE FACTURACIÓN 18760904200497, FECHA 01/12/2022, HABILITADO DESDE 0001 - 1000</div>
        <div>ACTIVIDAD ECONÓMICA CIIU 4771 · Tarifa ICA 11.04x1000</div>
      </div>
      <div class="fechas">
        <label for="f_exp">FECHA DE EXPEDICIÓN:</label><input type="date" id="f_exp" name="fecha_exp">
        <label for="f_ven">FECHA DE VENCIMIENTO:</label><input type="date" id="f_ven" name="fecha_ven">
      </div>
    </section>
    <section class="cliente">
      <div class="campo"><label>CLIENTE:</label><input name="cli_nombre" value="DETALLES SIN LÍMITE SAS"></div>
      <div class="campo"><label>DIRECCIÓN:</label><input name="cli_dir" value="CL 54 5 45"></div>
      <div class="campo"><label>C.C./N.I.T.:</label><input name="cli_nit" value="901234789"></div>
      <div class="campo"><label>TELÉFONO:</label><input name="cli_tel" value="323 2323232"></div>
      <div class="campo"><label>RESPONSABLE:</label><input name="cli_resp" value="49"></div>
      <div class="campo"><label>CORREO:</label><input name="cli_mail" type="email"></div>
      <div class="campo"><label>CIUDAD:</label><input name="cli_ciudad"></div>
      <div class="campo"><label>FORMA DE PAGO:</label>
        <div class="pago">
          <label><input type="radio" name="pago" value="contado"> Contado</label>
          <label><input type="radio" name="pago" value="credito" checked> Crédito</label>
        </div>
      </div>
    </section>
    <div class="tabla-wrap">
      <table id="items">
        <thead>
          <tr><th style="width:90px">REFERENCIA</th><th>ARTÍCULO Y/O SERVICIO</th><th style="width:110px">CANTIDAD DOCENAS</th><th style="width:130px">V/R UNITARIO</th><th style="width:140px">V/R TOTAL</th></tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <section class="pie">
      <div class="qr">
        <div class="codigo"><div role="img" aria-label="Espacio para el código QR"></div></div>
        <div class="info"><strong>Código Único de Factura - CUFE:</strong><input name="cufe" readonly placeholder="Lo asigna el proveedor tecnológico"></div>
        <div class="letras"><strong>VALOR TOTAL (en letras):</strong><span id="letras">Cero pesos</span></div>
      </div>
      <div class="sumas">
        <div class="etq">SUBTOTAL $</div><div class="valor" id="subtotal">0</div>
        <div class="etq iva">IVA: $ <span><input id="tasa" type="number" value="19" min="0" max="100"> %</span></div><div class="valor" id="iva">0</div>
        <div class="etq">TOTAL</div><div class="valor grande" id="total">0</div>
      </div>
    </section>
    <div class="ley">TÍTULO VALOR SEGÚN LEY 1231 DE 2008</div>
    <div class="firmas"><div>FIRMA Y SELLO ELABORADO</div><div>FIRMA Y SELLO RECIBIDO</div></div>
    <div class="impreso">IMPRESO POR: EL SOL LTDA · NIT: XXX · TEL: 54575641</div>
  </div>
</form>
<div class="acciones">
  <button type="button" id="agregar">+ Agregar ítem</button>
  <button type="button" class="principal" onclick="window.print()">Imprimir / guardar PDF</button>
</div>
<script src="app.js"></script>
</body>
</html>