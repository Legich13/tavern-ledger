import axios, { type AxiosError, type AxiosRequestConfig } from 'axios'

const http = axios.create({
  baseURL: '/api',
  headers: { Accept: 'application/json' },
  timeout: 10_000,
})

export async function request<T>(
  config: AxiosRequestConfig,
  options?: AxiosRequestConfig,
): Promise<T> {
  const { data } = await http.request<T>({ ...config, ...options })
  return data
}

export type ErrorType<T> = AxiosError<T>
