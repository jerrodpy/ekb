<script setup lang="ts">
const { invoices, loading, error, fetchInvoices, deleteInvoice } = useInvoices()

await fetchInvoices()

const deletingId = ref<number | null>(null)

function formatDate(dateStr: string) {
  return new Date(dateStr).toLocaleDateString('uk-UA', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  })
}

function formatAmount(amount: string) {
  return parseFloat(amount).toLocaleString('uk-UA', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

async function handleDelete(id: number, e: Event) {
  e.stopPropagation()
  if (!confirm('Are you sure you want to delete this invoice?')) return
  deletingId.value = id
  await deleteInvoice(id)
  deletingId.value = null
}
</script>

<template>
  <div>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
      <NuxtLink
        to="/invoices/create"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
      >
        + New Invoice
      </NuxtLink>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div
        class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"
      />
      <span class="ml-3 text-gray-600">Loading invoices...</span>
    </div>

    <div v-else-if="error" class="rounded-md bg-red-50 p-4">
      <p class="text-sm text-red-800">{{ error }}</p>
      <button
        class="mt-2 text-sm font-medium text-red-600 underline hover:text-red-500"
        @click="fetchInvoices()"
      >
        Try again
      </button>
    </div>

    <div v-else-if="invoices.length === 0" class="rounded-md bg-gray-50 py-12 text-center">
      <p class="text-gray-500">No invoices found</p>
    </div>

    <div v-else class="overflow-hidden rounded-lg bg-white shadow">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Number
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Supplier
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Gross Amount
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Status
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Due Date
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500"
            >
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
          <tr
            v-for="inv in invoices"
            :key="inv.id"
            class="cursor-pointer hover:bg-gray-50 transition-colors"
            @click="navigateTo(`/invoices/${inv.id}`)"
          >
            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
              {{ inv.number }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
              {{ inv.supplier_name }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-900">
              {{ formatAmount(inv.gross_amount) }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm">
              <StatusBadge :status="inv.status" />
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
              {{ formatDate(inv.due_date) }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
              <button
                class="text-red-600 hover:text-red-800 disabled:opacity-50"
                :disabled="deletingId === inv.id"
                @click="handleDelete(inv.id, $event)"
              >
                {{ deletingId === inv.id ? 'Deleting...' : 'Delete' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
