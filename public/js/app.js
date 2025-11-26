// app.js - maneja UI y llamadas fetch a /api/*.php
const API_BASE = '/my-appointments/api';


const form = document.getElementById('appointmentForm');
const messageBox = document.getElementById('message');
const listContainer = document.getElementById('listContainer');
const resetBtn = document.getElementById('resetBtn');

const modal = document.getElementById('modal');
const editForm = document.getElementById('editForm');
const closeModalBtn = document.getElementById('closeModal');

function showMessage(msg, ok=true){
  messageBox.textContent = msg;
  messageBox.style.color = ok ? 'green' : 'red';
  setTimeout(()=> { messageBox.textContent = '' }, 5000);
}

function handleError(err){
  console.error(err);
  showMessage(err.message || 'Error', false);
}

// Validación local: no permitir fechas pasadas
function validateDateTime(dateStr, timeStr){
  if(!dateStr || !timeStr) return false;
  const selected = new Date(`${dateStr}T${timeStr}`);
  return selected >= new Date();
}

// enviar POST JSON
async function postJSON(url, data){
  const res = await fetch(url, {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify(data)
  });
  return res.json();
}

async function fetchList(){
  try{
    const res = await fetch(API_BASE + '/list.php');
    const json = await res.json();
    renderList(json.data || []);
  }catch(e){ handleError(e) }
}

function renderList(items){
  if(items.length === 0){
    listContainer.innerHTML = '<p>No hay citas registradas.</p>';
    return;
  }
  listContainer.innerHTML = '';
  items.forEach(item => {
    const div = document.createElement('div');
    div.className = 'app-card';
    div.innerHTML = `
      <div class="app-left">
        <div class="app-meta">
          <strong>${escapeHtml(item.nombre)}</strong><br/>
          <small>${item.tipo_consulta} • ${item.fecha} ${item.hora.slice(0,5)}</small><br/>
          <small>${item.edad ? 'Edad: '+item.edad+' • ' : ''}${item.peso ? 'Peso: '+item.peso+'kg' : ''}</small>
        </div>
      </div>
      <div class="app-actions">
        <button class="btn-edit">Editar</button>
        <button class="btn-delete">Eliminar</button>
      </div>
    `;
    // acciones
    const editBtn = div.querySelector('.btn-edit');
    const delBtn = div.querySelector('.btn-delete');

    editBtn.addEventListener('click', ()=> openEdit(item));
    delBtn.addEventListener('click', ()=> {
      if(confirm('¿Eliminar esta cita?')) deleteAppointment(item.id);
    });

    listContainer.appendChild(div);
  });
}

function escapeHtml(s){ if(!s) return ''; return s.replace(/[&<>"']/g, c=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])) }

form.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const data = {
    nombre: form.nombre.value.trim(),
    edad: form.edad.value ? Number(form.edad.value) : null,
    peso: form.peso.value ? Number(form.peso.value) : null,
    tipo_consulta: form.tipo_consulta.value,
    fecha: form.fecha.value,
    hora: form.hora.value,
    sintomas: form.sintomas.value.trim()
  };

  if(!data.nombre || !data.tipo_consulta || !data.fecha || !data.hora){
    showMessage('Completa los campos obligatorios', false); return;
  }
  if(!validateDateTime(data.fecha, data.hora)){
    showMessage('La fecha/hora debe ser futura', false); return;
  }

  try {
    const res = await postJSON(API_BASE + '/create.php', data);
    if(res.success){
      showMessage('Cita agendada correctamente');
      form.reset();
      fetchList();
    } else {
      showMessage(res.error || 'No fue posible agendar', false);
    }
  } catch(e){ handleError(e) }
});

resetBtn.addEventListener('click', ()=> form.reset());

async function deleteAppointment(id){
  try {
    const res = await postJSON(API_BASE + '/delete.php', { id });
    if(res.success){ showMessage('Cita eliminada'); fetchList(); }
    else showMessage(res.error || 'Error al eliminar', false);
  } catch(e){ handleError(e) }
}

function openEdit(item){
  document.getElementById('editId').value = item.id;
  document.getElementById('editNombre').value = item.nombre;
  document.getElementById('editTipo').value = item.tipo_consulta;
  document.getElementById('editFecha').value = item.fecha;
  document.getElementById('editHora').value = item.hora.slice(0,5);
  document.getElementById('editSintomas').value = item.sintomas;
  modal.classList.remove('hidden');
}

closeModalBtn.addEventListener('click', ()=> modal.classList.add('hidden'));
window.addEventListener('click', (e)=> { if(e.target === modal) modal.classList.add('hidden') });

editForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const data = {
    id: Number(document.getElementById('editId').value),
    nombre: document.getElementById('editNombre').value.trim(),
    tipo_consulta: document.getElementById('editTipo').value.trim(),
    fecha: document.getElementById('editFecha').value,
    hora: document.getElementById('editHora').value,
    sintomas: document.getElementById('editSintomas').value.trim()
  };
  if(!data.nombre || !data.tipo_consulta || !data.fecha || !data.hora){
    showMessage('Completa los campos obligatorios', false); return;
  }
  if(!validateDateTime(data.fecha, data.hora)){
    showMessage('La fecha/hora debe ser futura', false); return;
  }
  try {
    const res = await postJSON(API_BASE + '/update.php', data);
    if(res.success){ showMessage('Cita actualizada'); modal.classList.add('hidden'); fetchList(); }
    else showMessage(res.error || 'Error al actualizar', false);
  } catch(e){ handleError(e) }
});

// cargar listado al inicio
fetchList();
