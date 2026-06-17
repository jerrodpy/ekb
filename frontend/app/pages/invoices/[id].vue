<script setup lang="ts">
const route = useRoute()
const {
  invoice,
  loading,
  error,
  saving,
  saveError,
  serverErrors,
  fetchInvoice,
  updateInvoice,
  updateStatus,
} = useInvoice()

await fetchInvoice(route.params.id as string)

const isPending = computed(() => invoice.value?.status === 'pending')

async function handleStatusChange(status: 'approved' | 'rejected') {
  const label = status === 'approved' ? 'approve' : 'reject'
  if (!confirm(`Are you sure you want to ${label} this invoice?`)) return
  await updateStatus(route.params.id as string, status)
}

function formatDate(dateStr: string) {
  return new Date(dateStr).toLocaleDateString('uk-UA', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}

function formatDateTime(dateStr: string) {
  return new Date(dateStr).toLocaleString('uk-UA', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function formatAmount(amount: string) {
  return parseFloat(amount).toLocaleString('uk-UA', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

async function handleSubmit(data: Record<string, unknown>) {
  const success = await updateInvoice(route.params.id as string, data)
  if (success) {
    await fetchInvoice(route.params.id as string)
  }
}
</script>

<template>
  <div>
    <NuxtLink
      to="/invoices"
      class="mb-4 inline-flex items-center text-sm text-blue-600 hover:text-blue-500"
    >
      &larr; Back to list
    </NuxtLink>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div
        class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"
      />
      <span class="ml-3 text-gray-600">Loading invoice...</span>
    </div>

    <div v-else-if="error" class="rounded-md bg-red-50 p-4">
      <p class="text-sm text-red-800">{{ error }}</p>
      <NuxtLink to="/invoices" class="mt-2 inline-block text-sm font-medium text-red-600 underline">
        Back to list
      </NuxtLink>
    </div>

    <template v-else-if="invoice">
      <div class="mb-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
          <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Invoice {{ invoice.number }}</h1>
            <div class="flex items-center gap-3">
              <template v-if="isPending">
                <button
                  :disabled="saving"
                  class="rounded-md bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
                  @click="handleStatusChange('approved')"
                >
                  Approve
                </button>
                <button
                  :disabled="saving"
                  class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                  @click="handleStatusChange('rejected')"
                >
                  Reject
                </button>
              </template>
              <StatusBadge :status="invoice.status" />
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-6 px-6 py-4 sm:grid-cols-2">
          <div>
            <h3 class="text-sm font-medium text-gray-500">Supplier</h3>
            <p class="mt-1 text-sm text-gray-900">{{ invoice.supplier_name }}</p>
          </div>
          <div>
            <h3 class="text-sm font-medium text-gray-500">Tax ID</h3>
            <p class="mt-1 text-sm text-gray-900">{{ invoice.supplier_tax_id }}</p>
          </div>

          <div>
            <h3 class="text-sm font-medium text-gray-500">Net Amount</h3>
            <p class="mt-1 text-sm text-gray-900">
              {{ formatAmount(invoice.net_amount) }} {{ invoice.currency }}
            </p>
          </div>
          <div>
            <h3 class="text-sm font-medium text-gray-500">VAT Amount</h3>
            <p class="mt-1 text-sm text-gray-900">
              {{ formatAmount(invoice.vat_amount) }} {{ invoice.currency }}
            </p>
          </div>
          <div>
            <h3 class="text-sm font-medium text-gray-500">Gross Amount</h3>
            <p class="mt-1 text-lg font-semibold text-gray-900">
              {{ formatAmount(invoice.gross_amount) }} {{ invoice.currency }}
            </p>
          </div>
          <div>
            <h3 class="text-sm font-medium text-gray-500">Currency</h3>
            <p class="mt-1 text-sm text-gray-900">{{ invoice.currency }}</p>
          </div>

          <div>
            <h3 class="text-sm font-medium text-gray-500">Issue Date</h3>
            <p class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.issue_date) }}</p>
          </div>
          <div>
            <h3 class="text-sm font-medium text-gray-500">Due Date</h3>
            <p class="mt-1 text-sm text-gray-900">{{ formatDate(invoice.due_date) }}</p>
          </div>

          <div class="sm:col-span-2">
            <p class="text-xs text-gray-400">
              Last updated: {{ formatDateTime(invoice.updated_at) }}
            </p>
          </div>
        </div>
      </div>

      <div class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Edit Invoice</h2>

        <div v-if="saveError" class="mb-4 rounded-md bg-red-50 p-4">
          <p class="text-sm text-red-800">{{ saveError }}</p>
          <ul
            v-if="Object.keys(serverErrors).length"
            class="mt-2 list-disc pl-5 text-sm text-red-700"
          >
            <li v-for="(msgs, field) in serverErrors" :key="field">
              {{ field }}: {{ msgs.join(', ') }}
            </li>
          </ul>
        </div>

        <div v-if="saving" class="flex items-center py-4">
          <div
            class="h-5 w-5 animate-spin rounded-full border-2 border-blue-600 border-t-transparent"
          />
          <span class="ml-2 text-sm text-gray-600">Saving...</span>
        </div>

        <InvoiceForm :invoice="invoice" @submit="handleSubmit" />
      </div>
    </template>
  </div>
</template>
