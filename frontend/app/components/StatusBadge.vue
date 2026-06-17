<script setup lang="ts">
import type { InvoiceStatus } from '~/types/invoice'

const props = defineProps<{
  status: InvoiceStatus
}>()

const badgeClass = computed(() => {
  switch (props.status) {
    case 'approved':
      return 'bg-green-100 text-green-800'
    case 'rejected':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-yellow-100 text-yellow-800'
  }
})
</script>

<template>
  <span
    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
    :class="badgeClass"
  >
    {{ status }}
  </span>
</template>
