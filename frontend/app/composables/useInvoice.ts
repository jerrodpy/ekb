import type { Invoice } from '~/types/invoice'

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
      const err = e as import('~/types/invoice').ApiError
      saveError.value = err.message || 'Failed to update invoice'
      serverErrors.value = err.errors || {}
      return false
    } finally {
      saving.value = false
    }
  }

  async function updateStatus(id: string | number, status: 'approved' | 'rejected') {
    saving.value = true
    saveError.value = null
    serverErrors.value = {}

    try {
      invoice.value = await api.patch<Invoice>(`/invoices/${id}/status`, { status })
      return true
    } catch (e: unknown) {
      const err = e as import('~/types/invoice').ApiError
      saveError.value = err.message || 'Failed to update status'
      serverErrors.value = err.errors || {}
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
