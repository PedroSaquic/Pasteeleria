<template>
  <div class="container">
    <h2>Registrar Nuevo Pastel</h2>

    <fieldset class="form-fieldset">
      <legend class="form-legend">Datos del Pastel</legend>
      <div class="form-group">
        <label>Nombre del Pastel:</label>
        <input v-model="pastel.nombre" type="text" placeholder="Ej: Tres Leches" />
      </div>
      <div class="form-group">
        <label>Descripción:</label>
        <textarea v-model="pastel.descripcion" placeholder="Detalles del pastel..."></textarea>
      </div>
      <div class="form-row">
        <div>
          <label>Preparado por:</label>
          <input v-model="pastel.preparado_por" type="text" placeholder="Tu nombre" />
        </div>
        <div>
          <label>Fecha Creación:</label>
          <input v-model="pastel.fecha_creacion" type="date" />
        </div>
        <div>
          <label>Fecha Vencimiento:</label>
          <input v-model="pastel.fecha_vencimiento" type="date" />
        </div>
      </div>
    </fieldset>

    <fieldset class="form-fieldset detalle-section">
      <legend class="form-legend">Agregar Ingredientes al Detalle</legend>
      <div class="form-row">
        <div class="flex-3">
          <label>Seleccionar Ingrediente:</label>
          <select v-model="nuevoIngrediente.id_ingrediente">
            <option value="" disabled>Seleccione uno...</option>
            <option v-for="ing in catálogoIngredientes" :key="ing.id_ingrediente" :value="ing.id_ingrediente">
              {{ ing.nombre }}
            </option>
          </select>
        </div>
        <div class="flex-1">
          <label>Cantidad:</label>
          <input v-model.number="nuevoIngrediente.cantidad" type="number" min="0.1" step="0.1" />
        </div>
        <div class="flex-2">
          <label>Unidad de Medida:</label>
          <input v-model="nuevoIngrediente.unidad_medida" type="text" placeholder="Ej: gramos, unidades" />
        </div>
        <div class="btn-align-end">
          <button type="button" @click="agregarAlDetalle" class="btn-add-detalle">➕ Agregar</button>
        </div>
      </div>
    </fieldset>

    <h3>Ingredientes Añadidos</h3>
    <table class="table-registro-detalle" width="100%">
      <thead>
        <tr>
          <th>Ingrediente</th>
          <th>Cantidad</th>
          <th>Medida</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item, index) in pastel.ingredientes" :key="index">
          <td>{{ obtenerNombreIngrediente(item.id_ingrediente) }}</td>
          <td>{{ item.cantidad }}</td>
          <td>{{ item.unidad_medida }}</td>
          <td>
            <button @click="eliminarDelDetalle(index)" class="btn-delete-detalle">Quitar</button>
          </td>
        </tr>
        <tr v-if="pastel.ingredientes.length === 0">
          <td colspan="4" class="text-center-muted">No has agregado ingredientes todavía.</td>
        </tr>
      </tbody>
    </table>

    <button @click="guardarPastel" class="btn-submit-form">Guardar Pastel Completo</button>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';

const pastel = ref({
  nombre: '',
  descripcion: '',
  preparado_por: '',
  fecha_creacion: new Date().toISOString().slice(0, 10), 
  fecha_vencimiento: '',
  ingredientes: [] 
});

const nuevoIngrediente = ref({
  id_ingrediente: '',
  cantidad: 1,
  unidad_medida: ''
});

const catálogoIngredientes = ref([]);

const cargarCatálogo = async () => {
  try {
    const response = await api.get('ingredientes.php');
    if (response.data.status === 'success') {
      catálogoIngredientes.value = response.data.data;
    }
  } catch (error) {
    alert('Error al cargar el catálogo de ingredientes: ' + error.message);
  }
};

const agregarAlDetalle = () => {
  if (!nuevoIngrediente.value.id_ingrediente || nuevoIngrediente.value.cantidad <= 0 || !nuevoIngrediente.value.unidad_medida) {
    alert('Por favor completa todos los campos del ingrediente.');
    return;
  }

  pastel.value.ingredientes.push({ ...nuevoIngrediente.value });

  nuevoIngrediente.value.id_ingrediente = '';
  nuevoIngrediente.value.cantidad = 1;
  nuevoIngrediente.value.unidad_medida = '';
};

const eliminarDelDetalle = (index) => {
  pastel.value.ingredientes.splice(index, 1);
};

const obtenerNombreIngrediente = (id) => {
  const ing = catálogoIngredientes.value.find(i => i.id_ingrediente === id);
  return ing ? ing.nombre : 'Desconocido';
};

const guardarPastel = async () => {
  try {
    const response = await api.post('pasteles.php', pastel.value);
    if (response.data.status === 'success') {
      alert('¡Pastel y receta guardados con éxito!');
      pastel.value = {
        nombre: '',
        descripcion: '',
        preparado_por: '',
        fecha_creacion: new Date().toISOString().slice(0, 10),
        fecha_vencimiento: '',
        ingredientes: []
      };
    }
  } catch (error) {
    alert('Error al guardar: ' + (error.response?.data?.message || error.message));
  }
};

onMounted(() => {
  cargarCatálogo();
});
</script>