<template>
  <div class="container">
    <div class="reporte-header-row">
      <h2>Control y Reporte de Pasteles</h2>
      <button 
        v-if="pasteles.length > 0" 
        @click="exportarAPDF" 
        class="btn-submit-action"
        style="background-color: #007bff;"
      >
        Exportar a PDF
      </button>
    </div>

    <div v-if="editando" class="modal-overlay">
      <div class="modal-content">
        <h3>Modificar Receta y Pastel</h3>
        <div class="form-group">
          <label>Nombre:</label>
          <input v-model="pastelEdicion.nombre" type="text" />
        </div>
        <div class="form-group">
          <label>Descripción:</label>
          <textarea v-model="pastelEdicion.descripcion"></textarea>
        </div>
        <div class="form-row">
          <div>
            <label>Encargado:</label>
            <input v-model="pastelEdicion.preparado_por" type="text" />
          </div>
          <div>
            <label>Vencimiento:</label>
            <input v-model="pastelEdicion.fecha_vencimiento" type="date" />
          </div>
        </div>

        <h4>Ingredientes de la Receta</h4>
        <div class="agregar-ing-row">
          <select v-model="nuevoIng.id_ingrediente">
            <option value="" disabled>Seleccione ingrediente...</option>
            <option v-for="i in catalogo" :key="i.id_ingrediente" :value="i.id_ingrediente">
              {{ i.nombre }}
            </option>
          </select>
          <input v-model.number="nuevoIng.cantidad" type="number" class="input-cantidad" />
          <input v-model="nuevoIng.unidad_medida" type="text" placeholder="Medida" class="input-medida" />
          <button type="button" @click="agregarIngEdicion" class="btn-add">➕</button>
        </div>

        <table class="table-detalle-modal" width="100%">
          <tr v-for="(ing, idx) in pastelEdicion.ingredientes" :key="idx">
            <td>{{ ing.nombre || buscarNombreCatalogo(ing.id_ingrediente) }}</td>
            <td>{{ ing.cantidad }} {{ ing.unidad_medida }}</td>
            <td>
              <button @click="pastelEdicion.ingredientes.splice(idx, 1)" class="btn-delete-small">❌</button>
            </td>
          </tr>
        </table>

        <div class="modal-actions">
          <button @click="actualizarPastel" class="btn-save">Guardar Todo</button>
          <button @click="editando = false" class="btn-close">Cerrar</button>
        </div>
      </div>
    </div>

    <div v-if="pasteles.length === 0" class="no-data">
      No hay pasteles registrados o activos en este momento.
    </div>

    <div id="reporte-pasteles-imprimible">
      <div class="pdf-only-title" style="display: none;">
        <h1>Reporte General de Pasteles y Recetas</h1>
        <p>Generado el: {{ new Date().toLocaleDateString() }}</p>
        <hr />
      </div>

      <div 
        v-for="pastel in pasteles" 
        :key="pastel.id_pastel" 
        class="pastel-card"
        style="page-break-inside: avoid;"
      >
        <div class="pastel-header">
          <h3>{{ pastel.nombre }}</h3>
          <div class="no-pdf">
            <button @click="abrirEdicion(pastel)" class="btn-action-edit">Editar</button>
            <button @click="eliminarPastel(pastel.id_pastel)" class="btn-action-delete">Dar de Baja</button>
          </div>
        </div>
        <p class="pastel-desc">{{ pastel.descripcion || 'Sin descripción.' }}</p>
        <small class="pastel-meta">Por: {{ pastel.preparado_por }} | Vence: {{ pastel.fecha_vencimiento }}</small>

        <div class="detalle-box">
          <ul>
            <li v-for="ing in pastel.ingredientes" :key="ing.id_ingrediente">
              🔹 {{ ing.nombre }}: {{ ing.cantidad }} {{ ing.unidad_medida }}
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'; 
import api from '../services/api';
import html2pdf from 'html2pdf.js';
const pasteles = ref([]);
const catalogo = ref([]);
const editando = ref(false);
const pastelEdicion = ref({});
const nuevoIng = ref({ id_ingrediente: '', cantidad: 1, unidad_medida: '' });

const cargarDatos = async () => {
  const resP = await api.get('pasteles.php');
  if (resP.data.status === 'success') pasteles.value = resP.data.data;
  
  const resI = await api.get('ingredientes.php');
  if (resI.data.status === 'success') catalogo.value = resI.data.data;
};

const exportarAPDF = () => {
  const elemento = document.getElementById('reporte-pasteles-imprimible');
  
  const opciones = {
    margin:       15,
    filename:     'Reporte-Inventario-Pasteles.pdf',
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { 
      scale: 2,
      useCORS: true,
      ignoreElements: (el) => el.classList.contains('no-pdf')
    },
    jsPDF:        { unit: 'mm', format: 'letter', orientation: 'portrait' }
  };

  const tituloPdf = elemento.querySelector('.pdf-only-title');
  if (tituloPdf) tituloPdf.style.display = 'block';

  html2pdf().set(opciones).from(elemento).save().then(() => {
    if (tituloPdf) tituloPdf.style.display = 'none';
  });
};

const eliminarPastel = async (id) => {
  if (confirm('¿Deseas dar de baja este pastel?')) {
    await api.delete(`pasteles.php?id=${id}`);
    cargarDatos();
  }
};

const abrirEdicion = (pastel) => {
  pastelEdicion.value = JSON.parse(JSON.stringify(pastel)); 
  editando.value = true;
};

const agregarIngEdicion = () => {
  if (!nuevoIng.value.id_ingrediente || !nuevoIng.value.unidad_medida) return;
  pastelEdicion.value.ingredientes.push({ ...nuevoIng.value });
  nuevoIng.value = { id_ingrediente: '', cantidad: 1, unidad_medida: '' };
};

const buscarNombreCatalogo = (id) => {
  return catalogo.value.find(c => c.id_ingrediente === id)?.nombre || 'Ingrediente';
};

const actualizarPastel = async () => {
  try {
    const res = await api.put('pasteles.php', pastelEdicion.value);
    if (res.data.status === 'success') {
      alert('¡Pastel y receta actualizados con éxito!');
      editando.value = false;
      cargarDatos();
    }
  } catch (e) {
    alert('Error al actualizar: ' + (e.response?.data?.message || e.message));
  }
};

onMounted(cargarDatos);
</script>