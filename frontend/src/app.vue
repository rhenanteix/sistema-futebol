<script setup>
import { ref } from 'vue'
import ChampionshipsView from './components/ChampionshipsView.vue'
import TeamsView from './components/TeamsView.vue'

const tab = ref('championships')
</script>

<template>
  <main>
    <h1>⚽ Jogos de Futebol</h1>

    <nav>
      <button :class="{ active: tab === 'championships' }" @click="tab = 'championships'">Campeonatos</button>
      <button :class="{ active: tab === 'teams' }" @click="tab = 'teams'">Times</button>
    </nav>

    <ChampionshipsView v-if="tab === 'championships'" />
    <TeamsView v-else />
  </main>
</template>

<style>
body { font-family: system-ui, sans-serif; margin: 0; background: #fafafa; color: #222; }
main { max-width: 960px; margin: 0 auto; padding: 1rem 1.5rem 3rem; }
nav { display: flex; gap: 0.5rem; margin-bottom: 1.2rem; }
nav button { padding: 0.5rem 1rem; cursor: pointer; border: 1px solid #ccc; background: #fff; border-radius: 6px; }
nav button.active { background: #222; color: #fff; }
</style>