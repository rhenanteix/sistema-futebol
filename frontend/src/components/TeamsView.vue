<script setup>
import { ref } from 'vue'
import { apiGet } from '../api'
import MatchList from './MatchList.vue'
import StaleNotice from './StaleNotice.vue'

const query = ref('')
const options = ref([])
const searched = ref(false)
const selected = ref(null)
const fixtures = ref([])
const results = ref([])
const stale = ref(false)
const lastSyncedAt = ref(null)
const loading = ref(false)
const error = ref('')

async function search() {
  error.value = ''
  selected.value = null
  fixtures.value = []
  results.value = []
  options.value = []
  searched.value = false
  loading.value = true
  try {
    const { data } = await apiGet('/teams/search', { q: query.value })
    options.value = data
    searched.value = true
    if (data.length === 1) await select(data[0]) // só um: não precisa perguntar
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

async function select(team) {
  selected.value = team
  loading.value = true
  error.value = ''
  try {
    const [f, r] = await Promise.all([
      apiGet(`/teams/${team.id}/fixtures`),
      apiGet(`/teams/${team.id}/results`),
    ])
    fixtures.value = f.data
    results.value = r.data
    stale.value = f.meta.stale || r.meta.stale
    lastSyncedAt.value = f.meta.last_synced_at
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div>
    <form @submit.prevent="search">
      <input v-model="query" placeholder="Nome do time (ex.: flamengo, atlet...)" />
      <button type="submit" :disabled="loading">Buscar</button>
    </form>

    <p v-if="loading">Carregando...</p>
    <p v-if="error" class="error">{{ error }}</p>

    <p v-if="searched && !options.length" class="empty">
      Nenhum time encontrado. Os times aparecem após a primeira consulta do campeonato (aba Campeonatos).
    </p>

    <div v-if="options.length > 1">
      <p>Encontramos mais de um time. Qual deles?</p>
      <ul class="options">
        <li v-for="t in options" :key="t.id">
          <button :class="{ active: selected?.id === t.id }" @click="select(t)">{{ t.name }}</button>
        </li>
      </ul>
    </div>

    <template v-if="selected">
      <h2>{{ selected.name }}</h2>
      <StaleNotice :stale="stale" :last-synced-at="lastSyncedAt" />
      <MatchList title="Próximas partidas" :matches="fixtures" />
      <MatchList title="Resultados recentes" :matches="results" show-score />
    </template>
  </div>
</template>

<style scoped>
input { padding: 0.4rem; width: 18rem; margin-right: 0.5rem; }
.options { list-style: none; padding: 0; display: flex; gap: 0.5rem; flex-wrap: wrap; }
.active { font-weight: bold; }
.error { color: #b00020; }
.empty { color: #777; }
</style>