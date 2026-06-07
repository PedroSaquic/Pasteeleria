<template>
  <div class="dashboard-layout">
    
    <aside class="sidebar">
      <div class="sidebar-brand">
        <h2>Pastelería App</h2>
      </div>
      <nav class="sidebar-menu">
        <button 
          :class="{ active: vistaActual === 'pasteles' }" 
          @click="vistaActual = 'pasteles'"
        >
          Registrar Pastel
        </button>
        <button 
          :class="{ active: vistaActual === 'ingredientes' }" 
          @click="vistaActual = 'ingredientes'"
        >
          Gestionar Ingredientes
        </button>
        <button 
          :class="{ active: vistaActual === 'reporte' }" 
          @click="vistaActual = 'reporte'"
        >
          Ver Reportes / Editar
        </button>
      </nav>
      <div class="sidebar-footer">
        <small>Vue + PHP</small>
      </div>
    </aside>

    <main class="content-area">
      <FormularioPastel v-if="vistaActual === 'pasteles'" />
      <GestionIngredientes v-else-if="vistaActual === 'ingredientes'" />
      <ReportePasteles v-else-if="vistaActual === 'reporte'" />
    </main>

  </div>
</template>

<script setup>
import { ref } from 'vue';
import FormularioPastel from './components/FormularioPastel.vue';
import GestionIngredientes from './components/GestionIngredientes.vue';
import ReportePasteles from './components/ReportePasteles.vue';

const vistaActual = ref('pasteles');
</script>