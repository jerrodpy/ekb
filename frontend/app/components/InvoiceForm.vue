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

const schema = toTypedSchema(
  z.object({
    net_amount: z.number({ message: 'Required' }).gt(0, 'Must be greater than 0'),
    vat_amount: z.number({ message: 'Required' }).gte(0, 'Must be 0 or more'),
    due_date: z.string().min(1, 'Required'),
  }),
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

const issueDate = computed(() => toDateInput(props.invoice.issue_date))

const onSubmit = handleSubmit((values) => {
  if (values.due_date < issueDate.value) return

  emit('submit', {
    number: props.invoice.number,
    supplier_name: props.invoice.supplier_name,
    supplier_tax_id: props.invoice.supplier_tax_id,
    currency: props.invoice.currency,
    status: props.invoice.status,
    issue_date: issueDate.value,
    net_amount: values.net_amount,
    vat_amount: values.vat_amount,
    gross_amount: parseFloat(grossAmount.value),
    due_date: values.due_date,
  })
})
</script>

<template>
  <form class="space-y-4" @submit.prevent="onSubmit">
    <div v-if="isLocked" class="rounded-md bg-gray-100 p-4 text-sm text-gray-600">
      Editing is disabled — invoice status is "{{ invoice.status }}"
    </div>

    <FormField label="Net Amount" :error="errors.net_amount">
      <input
        v-model.number="netAmount"
        type="number"
        step="0.01"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:bg-gray-100"
      />
    </FormField>

    <FormField label="VAT Amount" :error="errors.vat_amount">
      <input
        v-model.number="vatAmount"
        type="number"
        step="0.01"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:bg-gray-100"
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

    <FormField label="Due Date" :error="errors.due_date">
      <input
        v-model="dueDate"
        type="date"
        :min="issueDate"
        :disabled="isLocked"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:bg-gray-100"
      />
    </FormField>

    <button
      v-if="!isLocked"
      type="submit"
      class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
    >
      Save Changes
    </button>
  </form>
</template>
