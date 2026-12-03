<script setup>
import { computed } from 'vue'

const props = defineProps({
  stale: Boolean,
  lastSyncedAt: String,
})

const formatted = computed(() =>
  props.lastSyncedAt
    ? new Date(props.lastSyncedAt).toLocaleString('pt-BR', { timeZone: 'America/Sao_Paulo' })
    : null,
)
</script>

<template>
  <div v-if="stale" class="notice">
    ⚠️ A API externa está indisponível. Exibindo os últimos dados armazenados, que podem estar
    desatualizados<span v-if="formatted"> (última atualização: {{ formatted }})</span>.
  </div>
</template>

<style scoped>
.notice {
  background: #fff3cd;
  border: 1px solid #ffe69c;
  color: #664d03;
  padding: 0.6rem 0.8rem;
  border-radius: 6px;
  margin: 0.8rem 0;
}
</style>