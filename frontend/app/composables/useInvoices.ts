import type { Invoice, PaginatedResponse } from '~/types/invoice'

export function useInvoices() {
  const api = useApi()
  const invoices = ref<Invoice[]>([])
  const total = ref(0)
  const lastPage = ref(1)
  const currentPage = ref(1)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const deleting = ref(false)

  async function fetchInvoices(page = 1, perPage = 20) {
    loading.value = true
    error.value = null

    try {
      const data = await api.get<PaginatedResponse<Invoice>>(
        `/invoices?current_page=${page}&per_page=${perPage}`,
      )
      invoices.value = data.items
      total.value = data.total
      lastPage.value = data.last_page
      currentPage.value = data.current_page
    } catch (e: unknown) {
      error.value = e instanceof Error ? e.message : 'Failed to load invoices'
    } finally {
      loading.value = false
    }
  }

  async function deleteInvoice(id: number) {
    if (deleting.value) return false
    deleting.value = true

    try {
      await api.del(`/invoices/${id}`)
      await fetchInvoices(currentPage.value)
      return true
    } catch (e: unknown) {
      error.value = e instanceof Error ? e.message : 'Failed to delete invoice'
      return false
    } finally {
      deleting.value = false
    }
  }

  return {
    invoices,
    total,
    lastPage,
    currentPage,
    loading,
    error,
    deleting,
    fetchInvoices,
    deleteInvoice,
  }
}
