<script setup>
defineProps({
  title: String,
  matches: { type: Array, default: () => [] },
  showScore: Boolean,
})
</script>

<template>
  <section>
    <h3>{{ title }}</h3>
    <p v-if="!matches.length" class="empty">Nenhuma partida encontrada.</p>

    <table v-else>
      <thead>
        <tr>
          <th>Data (Brasília)</th>
          <th>Mandante</th>
          <th v-if="showScore">Placar</th>
          <th v-else></th>
          <th>Visitante</th>
          <th>Competição</th>
          <th>Estádio</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="m in matches" :key="m.id">
          <td>{{ m.date_local_formatted }}</td>
          <td class="right">{{ m.home_team.name }}</td>
          <td class="center">
            <strong v-if="showScore && m.score">{{ m.score.home }} x {{ m.score.away }}</strong>
            <span v-else>x</span>
          </td>
          <td>{{ m.away_team.name }}</td>
          <td>{{ m.competition }}</td>
          <td>{{ m.venue ?? 'Não informado' }}</td>
        </tr>
      </tbody>
    </table>
  </section>
</template>

<style scoped>
table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
th, td { padding: 0.45rem 0.5rem; border-bottom: 1px solid #e5e5e5; text-align: left; }
.right { text-align: right; }
.center { text-align: center; white-space: nowrap; }
.empty { color: #777; }
</style>