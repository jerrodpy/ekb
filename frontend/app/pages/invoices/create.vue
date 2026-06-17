<script setup lang="ts">
import { useForm, useField } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import { ApiError } from '~/types/invoice'

const api = useApi()
const saving = ref(false)
const saveError = ref<string | null>(null)
const serverErrors = ref<Record<string, string[]>>({})

const schema = toTypedSchema(
  z
    .object({
      number: z.string().min(1, 'Required'),
      supplier_name: z.string().min(1, 'Required'),
      supplier_tax_id: z.string().min(1, 'Required'),
      net_amount: z.number({ message: 'Required' }).gt(0, 'Must be greater than 0'),
      vat_amount: z.number({ message: 'Required' }).gte(0, 'Must be 0 or more'),
      currency: z.string().max(3).default('UAH'),
      issue_date: z.string().min(1, 'Required'),
      due_date: z.string().min(1, 'Required'),
    })
    .refine((data) => data.due_date >= data.issue_date, {
      message: 'Must be on or after issue date',
      path: ['due_date'],
    }),
)

const { handleSubmit, errors } = useForm({ validationSchema: schema })

const { value: number } = useField<string>('number')
const { value: supplierName } = useField<string>('supplier_name')
const { value: supplierTaxId } = useField<string>('supplier_tax_id')
const { value: netAmount } = useField<number>('net_amount')
const { value: vatAmount } = useField<number>('vat_amount')
const { value: currency } = useField<string>('currency', undefined, { initialValue: 'UAH' })
const { value: issueDate } = useField<string>('issue_date')
const { value: dueDate } = useField<string>('due_date')

const grossAmount = computed(() => {
  const net = Number(netAmount.value) || 0
  const vat = Number(vatAmount.value) || 0
  return (net + vat).toFixed(2)
})

const onSubmit = handleSubmit(async (values) => {
  saving.value = true
  saveError.value = null
  serverErrors.value = {}

  try {
    await api.post('/invoices', {
      ...values,
      gross_amount: parseFloat(grossAmount.value),
    })
    await navigateTo('/invoices')
  } catch (e: unknown) {
    if (e instanceof ApiError) {
      saveError.value = e.message
      serverErrors.value = e.errors
    } else {
      saveError.value = e instanceof Error ? e.message : 'Failed to create invoice'
    }
  } finally {
    saving.value = false
  }
})
</script>

<template>
  <div>
    <NuxtLink
      to="/invoices"
      class="mb-4 inline-flex items-center text-sm text-blue-600 hover:text-blue-500"
    >
      &larr; Back to list
    </NuxtLink>

    <h1 class="mb-6 text-2xl font-bold text-gray-900">New Invoice</h1>

    <div class="rounded-lg bg-white p-6 shadow">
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

      <form class="space-y-4" @submit.prevent="onSubmit">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <FormField label="Number" :error="errors.number">
            <input
              v-model="number"
              type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Currency">
            <input
              v-model="currency"
              type="text"
              maxlength="3"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Supplier Name" :error="errors.supplier_name">
            <input
              v-model="supplierName"
              type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Supplier Tax ID" :error="errors.supplier_tax_id">
            <input
              v-model="supplierTaxId"
              type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Net Amount" :error="errors.net_amount">
            <input
              v-model.number="netAmount"
              type="number"
              step="0.01"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="VAT Amount" :error="errors.vat_amount">
            <input
              v-model.number="vatAmount"
              type="number"
              step="0.01"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Gross Amount (auto)">
            <input
              :value="grossAmount"
              type="text"
              disabled
              class="mt-1 block w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-gray-500"
            />
          </FormField>

          <div />

          <FormField label="Issue Date" :error="errors.issue_date">
            <input
              v-model="issueDate"
              type="date"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>

          <FormField label="Due Date" :error="errors.due_date">
            <input
              v-model="dueDate"
              type="date"
              :min="issueDate"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </FormField>
        </div>

        <button
          type="submit"
          :disabled="saving"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {{ saving ? 'Creating...' : 'Create Invoice' }}
        </button>
      </form>
    </div>
  </div>
</template>
