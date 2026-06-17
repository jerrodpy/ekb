import { ApiError } from '~/types/invoice'
import type { ApiEnvelope } from '~/types/invoice'
import type { NitroFetchOptions, NitroFetchRequest } from 'nitropack'

type FetchOptions = NitroFetchOptions<NitroFetchRequest>

export function useApi() {
  const config = useRuntimeConfig()
  const baseURL = import.meta.server
    ? (config.apiBaseServer as string)
    : (config.public.apiBase as string)

  async function request<T>(url: string, options: FetchOptions = {}): Promise<T> {
    try {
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
        throw new ApiError(
          response.message || 'API error',
          response.code,
          response.errors_bag?.errors,
        )
      }

      return response.data
    } catch (e) {
      if (e instanceof ApiError) throw e
      const fetchErr = e as { statusCode?: number; data?: ApiEnvelope<unknown>; message?: string }
      throw new ApiError(
        fetchErr.data?.message || fetchErr.message || 'Network error',
        fetchErr.statusCode,
        fetchErr.data?.errors_bag?.errors,
      )
    }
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
