<script setup>
import { onMounted, ref } from 'vue'
import { apiGet } from '../api'
import MatchList from './MatchList.vue'
import StaleNotice from './StaleNotice.vue'

const championships = ref([])
const selectedId = ref('')
const fixtures = ref([])
const results = ref([])
const stale = ref(false)
const lastSyncedAt = ref(null)
const loading = ref(false)
const error = ref('')

onMounted(async () => {
  loading.value = true
  try {
    const { data, meta } = await apiGet('/championships')
    championships.value = data
    stale.value = meta.stale
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
})

async function load() {
  if (!selectedId.value) return
  loading.value = true
  error.value = ''
  try {
    const [f, r] = await Promise.all([
      apiGet(`/championships/${selectedId.value}/fixtures`),
      apiGet(`/championships/${selectedId.value}/results`),
    ])
    fixtures.value = f.data
    results.value = r.data
    stale.value = f.meta.stale || r.meta.stale
    lastSyncedAt.value = f.meta.last_synced_at
  } catch (e) {
    error.value = e.message
    fixtures.value = []
    results.value = []
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <label>
      Campeonato:
      <select v-model="selectedId" @change="load">
        <option value="" disabled>Selecione...</option>
        <option v-for="c in championships" :key="c.id" :value="c.id">
          {{ c.name }} ({{ c.country }})
        </option>
      </select>
    </label>

    <p v-if="loading">Carregando...</p>
    <p v-if="error" class="error">{{ error }}</p>
    <StaleNotice :stale="stale" :last-synced-at="lastSyncedAt" />

    <template v-if="selectedId && !loading && !error">
      <MatchList title="Próximas partidas" :matches="fixtures" />
      <MatchList title="Resultados recentes" :matches="results" show-score />
    </template>
  </div>
</template>

<style scoped>
select { margin-left: 0.5rem; padding: 0.3rem; }
.error { color: #b00020; }
</style>