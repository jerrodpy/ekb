export interface Invoice {
  id: number
  number: string
  supplier_name: string
  supplier_tax_id: string
  net_amount: string
  vat_amount: string
  gross_amount: string
  currency: string
  status: 'pending' | 'approved' | 'rejected'
  issue_date: string
  due_date: string
  created_at: string
  updated_at: string
}

export interface PaginatedResponse<T> {
  total: number
  last_page: number
  per_page: number
  current_page: number
  sort_order: Array<{ column: string; order: string }>
  filters: Record<string, unknown>
  items: T[]
}

export interface ApiError extends Error {
  errors?: Record<string, string[]>
  code?: number
}

export interface ApiEnvelope<T> {
  data: T
  message: string | null
  success: boolean
  errors_bag: {
    errors: Record<string, string[]>
  }
  code: number
}
