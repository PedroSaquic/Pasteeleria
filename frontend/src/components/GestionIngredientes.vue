<template>
  <div class="container">
    <h2>Gestión de Catálogo de Ingredientes</h2>
    
    <div class="card-formulario">
      <h3>{{ editando ? 'Editar Ingrediente' : '+ Agregar Ingrediente' }}</h3>
      <form @submit.prevent="guardarIngrediente">
        <div class="form-group">
          <label>Nombre:</label>
          <input v-model="ingrediente.nombre" type="text" required />
        </div>
        <div class="form-group">
          <label>Descripción:</label>
          <textarea v-model="ingrediente.descripcion"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Fecha Ingreso:</label>
            <input v-model="ingrediente.fecha_ingreso" type="date" required />
          </div>
          <div class="form-group">
            <label>Fecha Vencimiento:</label>
            <input v-model="ingrediente.fecha_vencimiento" type="date" required />
          </div>
        </div>
        <div class="actions-form-row">
          <button type="submit" class="btn-submit-action">{{ editando ? 'Guardar Cambios' : 'Registrar' }}</button>
          <button v-if="editando" type="button" @click="cancelarEdicion" class="btn-cancel-action">Cancelar</button>
        </div>
      </form>
    </div>

    <h3>Inventario Activo</h3>
    <table class="table-global-app" width="100%">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Ingreso</th>
          <th>Vence</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="ing in listaIngredientes" :key="ing.id_ingrediente">
          <td><strong>{{ ing.nombre }}</strong></td>
          <td>{{ ing.descripcion || '-' }}</td>
          <td>{{ ing.fecha_ingreso }}</td>
          <td>{{ ing.fecha_vencimiento }}</td>
          <td class="actions-cell-buttons">
            <button @click="cargarParaEditar(ing)" class="btn-table-edit" title="Editar">✏️</button>
            <button @click="eliminarIngrediente(ing.id_ingrediente)" class="btn-table-delete" title="Eliminar">🗑️</button>
          </td>
        </tr>
        <tr v-if="listaIngredientes.length === 0">
          <td colspan="5" class="text-center-muted">No hay ingredientes registrados en el inventario.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';   
import api from '../services/api';

const listaIngredientes = ref([]);
const editando = ref(false);

const ingredienteDefault = () => ({
  id_ingrediente: null,
  nombre: '',
  descripcion: '',
  fecha_ingreso: new Date().toISOString().slice(0, 10),
  fecha_vencimiento: ''
});

const ingrediente = ref(ingredienteDefault());

const listar = async () => {
  const res = await api.get('ingredientes.php');
  if (res.data.status === 'success') listaIngredientes.value = res.data.data;
};

const guardarIngrediente = async () => {
  try {
    if (editando.value) {
      await api.put('ingredientes.php', ingrediente.value);
    } else {
      await api.post('ingredientes.php', ingrediente.value);
    }
    alert('Operación exitosa');
    cancelarEdicion();
    listar();
  } catch (error) {
    alert(error.message);
  }
};

const cargarParaEditar = (ing) => {
  editando.value = true;
  ingrediente.value = { ...ing };
};

const cancelarEdicion = () => {
  editando.value = false;
  ingrediente.value = ingredienteDefault();
};

const eliminarIngrediente = async (id) => {
  if (confirm('¿Seguro que deseas eliminar este ingrediente?')) {
    await api.delete(`ingredientes.php?id=${id}`);
    listar();
  }
};

onMounted(listar);
</script>