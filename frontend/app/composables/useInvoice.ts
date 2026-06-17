import { ApiError } from '~/types/invoice'
import type { Invoice, InvoiceStatus } from '~/types/invoice'

export function useInvoice() {
  const api = useApi()
  const invoice = ref<Invoice | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const saving = ref(false)
  const saveError = ref<string | null>(null)
  const serverErrors = ref<Record<string, string[]>>({})

  async function fetchInvoice(id: string | number) {
    loading.value = true
    error.value = null

    try {
      invoice.value = await api.get<Invoice>(`/invoices/${id}`)
    } catch (e: unknown) {
      error.value = e instanceof Error ? e.message : 'Failed to load invoice'
    } finally {
      loading.value = false
    }
  }

  async function updateInvoice(id: string | number, data: Record<string, unknown>) {
    saving.value = true
    saveError.value = null
    serverErrors.value = {}

    try {
      invoice.value = await api.put<Invoice>(`/invoices/${id}`, data)
      return true
    } catch (e: unknown) {
      if (e instanceof ApiError) {
        saveError.value = e.message
        serverErrors.value = e.errors
      } else {
        saveError.value = e instanceof Error ? e.message : 'Failed to update invoice'
      }
      return false
    } finally {
      saving.value = false
    }
  }

  async function updateStatus(id: string | number, status: InvoiceStatus) {
    saving.value = true
    saveError.value = null
    serverErrors.value = {}

    try {
      invoice.value = await api.patch<Invoice>(`/invoices/${id}/status`, { status })
      return true
    } catch (e: unknown) {
      if (e instanceof ApiError) {
        saveError.value = e.message
        serverErrors.value = e.errors
      } else {
        saveError.value = e instanceof Error ? e.message : 'Failed to update status'
      }
      return false
    } finally {
      saving.value = false
    }
  }

  return {
    invoice,
    loading,
    error,
    saving,
    saveError,
    serverErrors,
    fetchInvoice,
    updateInvoice,
    updateStatus,
  }
}
