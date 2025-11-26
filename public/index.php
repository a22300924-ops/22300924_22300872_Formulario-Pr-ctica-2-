<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.html');
    exit;
}
?>
<!doctype html> 
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Agenda de Citas - Clínica</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <main class="container">
    <h1>Agenda de citas</h1>

    <section class="form-section">
      <form id="appointmentForm">
        <div class="row">
          <label>Nombre* <input type="text" name="nombre" id="nombre" required></label>
          <label>Edad <input type="number" name="edad" id="edad" min="0"></label>
          <label>Peso (kg) <input type="number" name="peso" id="peso" step="0.1" min="0"></label>
        </div>

        <div class="row">
          <label>Tipo de consulta* 
            <select name="tipo_consulta" id="tipo_consulta" required>
              <option value="">--Seleccionar--</option>
              <option>Consulta General</option>
              <option>Control</option>
              <option>Urgencia</option>
              <option>Psicología</option>
            </select>
          </label>

          <label>Fecha* <input type="date" name="fecha" id="fecha" required></label>
          <label>Hora* <input type="time" name="hora" id="hora" required></label>
        </div>

        <label>Síntomas / Observaciones
          <textarea name="sintomas" id="sintomas" rows="3"></textarea>
        </label>

        <div class="actions">
          <button type="submit" id="submitBtn">Agendar</button>
          <button type="button" id="resetBtn">Limpiar</button>
        </div>
      </form>
      <div id="message" class="message" aria-live="polite"></div>
    </section>

    <section class="list-section">
      <h2>Listado de citas</h2>
      <div id="listContainer"></div>
    </section>
  </main>

  <!-- modal edición simple -->
  <div id="modal" class="modal hidden">
    <div class="modal-content">
      <h3>Editar cita</h3>
      <form id="editForm">
        <input type="hidden" id="editId">
        <label>Nombre* <input type="text" id="editNombre" required></label>
        <label>Tipo de consulta* <input type="text" id="editTipo" required></label>
        <label>Fecha* <input type="date" id="editFecha" required></label>
        <label>Hora* <input type="time" id="editHora" required></label>
        <label>Síntomas <textarea id="editSintomas"></textarea></label>
        <div class="actions">
          <button type="submit">Guardar</button>
          <button type="button" id="closeModal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="js/app.js"></script>
</body>
</html>
