<script setup lang="ts">
import { useForm, useField } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import type { Invoice } from '~/types/invoice'

const props = defineProps<{
  invoice: Invoice
}>()

const emit = defineEmits<{
  submit: [data: Record<string, unknown>]
}>()

const isLocked = computed(() => props.invoice.status !== 'pending')

function toDateInput(dateStr: string): string {
  return dateStr.substring(0, 10)
}

const schema = computed(() =>
  toTypedSchema(
    z.object({
      net_amount: z.number({ message: 'Required' }).gt(0, 'Must be greater than 0'),
      vat_amount: z.number({ message: 'Required' }).gte(0, 'Must be 0 or more'),
      due_date: z
        .string()
        .min(1, 'Required')
        .refine(
          (val) => val >= toDateInput(props.invoice.issue_date),
          'Must be on or after issue date',
        ),
    }),
  ),
)

const { handleSubmit, errors } = useForm({
  validationSchema: schema,
  initialValues: {
    net_amount: parseFloat(props.invoice.net_amount),
    vat_amount: parseFloat(props.invoice.vat_amount),
    due_date: toDateInput(props.invoice.due_date),
  },
})

const { value: netAmount } = useField<number>('net_amount')
const { value: vatAmount } = useField<number>('vat_amount')
const { value: dueDate } = useField<string>('due_date')

const grossAmount = computed(() => {
  const net = Number(netAmount.value) || 0
  const vat = Number(vatAmount.value) || 0
  return (net + vat).toFixed(2)
})

const onSubmit = handleSubmit((values) => {
  emit('submit', {
    number: props.invoice.number,
    supplier_name: props.invoice.supplier_name,
    supplier_tax_id: props.invoice.supplier_tax_id,
    net_amount: values.net_amount,
    vat_amount: values.vat_amount,
    gross_amount: parseFloat(grossAmount.value),
    currency: props.invoice.currency,
    status: props.invoice.status,
    issue_date: toDateInput(props.invoice.issue_date),
    due_date: values.due_date,
  })
})
</script>

<template>
  <form class="space-y-4" @submit.prevent="onSubmit">
    <div v-if="isLocked" class="rounded-md bg-gray-100 p-4 text-sm text-gray-600">
      Editing is disabled — invoice status is "{{ invoice.status }}"
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Net Amount</label>
      <input
        v-model.number="netAmount"
        type="number"
        step="0.01"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
      />
      <p v-if="errors.net_amount" class="mt-1 text-sm text-red-600">{{ errors.net_amount }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">VAT Amount</label>
      <input
        v-model.number="vatAmount"
        type="number"
        step="0.01"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
      />
      <p v-if="errors.vat_amount" class="mt-1 text-sm text-red-600">{{ errors.vat_amount }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Gross Amount (auto)</label>
      <input
        :value="grossAmount"
        type="text"
        disabled
        class="mt-1 block w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-gray-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Due Date</label>
      <input
        v-model="dueDate"
        type="date"
        :min="toDateInput(invoice.issue_date)"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
      />
      <p v-if="errors.due_date" class="mt-1 text-sm text-red-600">{{ errors.due_date }}</p>
    </div>

    <button
      v-if="!isLocked"
      type="submit"
      class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
    >
      Save Changes
    </button>
  </form>
</template>
