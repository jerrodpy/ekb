import type { ApiEnvelope, ApiError } from '~/types/invoice'
import type { NitroFetchOptions, NitroFetchRequest } from 'nitropack'

type FetchOptions = NitroFetchOptions<NitroFetchRequest>

export function useApi() {
  const config = useRuntimeConfig()
  const baseURL = import.meta.server
    ? (config.apiBaseServer as string)
    : (config.public.apiBase as string)

  async function request<T>(url: string, options: FetchOptions = {}): Promise<T> {
    const response = await $fetch<ApiEnvelope<T>>(url, {
      baseURL,
      ...options,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...options.headers,
      },
    })

    if (!response.success) {
      const error: ApiError = new Error(response.message || 'API error')
      error.errors = response.errors_bag?.errors || {}
      error.code = response.code
      throw error
    }

    return response.data
  }

  function get<T>(url: string) {
    return request<T>(url, { method: 'GET' })
  }

  function post<T>(url: string, body: Record<string, unknown>) {
    return request<T>(url, { method: 'POST', body })
  }

  function put<T>(url: string, body: Record<string, unknown>) {
    return request<T>(url, { method: 'PUT', body })
  }

  function patch<T>(url: string, body: Record<string, unknown>) {
    return request<T>(url, { method: 'PATCH', body })
  }

  function del<T>(url: string) {
    return request<T>(url, { method: 'DELETE' })
  }

  return { get, post, put, patch, del }
}
