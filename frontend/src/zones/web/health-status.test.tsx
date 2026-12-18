import '@testing-library/jest-dom/vitest'

import { cleanup, render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { http, HttpResponse } from 'msw'
import { setupServer } from 'msw/node'
import { afterAll, afterEach, beforeAll, expect, test } from 'vitest'

import { QueryProvider } from '@/shared/providers/query-provider'

import { HealthStatus } from './health-status'

const server = setupServer()
const url = 'http://gateway/api/health'

beforeAll(() => server.listen({ onUnhandledRequest: 'error' }))
afterEach(() => {
  cleanup()
  server.resetHandlers()
})
afterAll(() => server.close())

test('блокирует повтор до ответа и восстанавливает связь после ошибки 503', async () => {
  const user = userEvent.setup()
  const first = Promise.withResolvers<Response>()
  const retry = Promise.withResolvers<Response>()
  let calls = 0
  server.use(http.get(url, () => (++calls === 1 ? first : retry).promise))

  render(<HealthStatus />, { wrapper: QueryProvider })

  const status = screen.getByRole('status')
  const button = screen.getByRole('button', { name: 'Проверить снова' })
  expect(status).toHaveTextContent('Проверяем связь')
  expect(button).toBeDisabled()

  first.resolve(HttpResponse.json({ status: 'unavailable' }, { status: 503 }))
  expect(await screen.findByText('Сервис недоступен')).toBeVisible()
  await user.click(button)
  expect(status).toHaveTextContent('Проверяем связь')
  expect(button).toBeDisabled()
  await user.click(button)

  retry.resolve(HttpResponse.json({ status: 'ok' }))
  expect(await screen.findByText('Все системы работают')).toBeVisible()
  expect(button).toBeEnabled()
  expect(calls).toBe(2)
})

test('убирает прежний успех при потере сети', async () => {
  const user = userEvent.setup()
  server.use(http.get(url, () => HttpResponse.json({ status: 'ok' })))
  render(<HealthStatus />, { wrapper: QueryProvider })
  expect(await screen.findByText('Все системы работают')).toBeVisible()

  server.use(http.get(url, () => HttpResponse.error()))
  await user.click(screen.getByRole('button', { name: 'Проверить снова' }))
  expect(await screen.findByText('Сервис недоступен')).toBeVisible()
  expect(screen.queryByText('Все системы работают')).not.toBeInTheDocument()
})

test('не сообщает об успехе при некорректном ответе', async () => {
  server.use(http.get(url, () => HttpResponse.json({})))
  render(<HealthStatus />, { wrapper: QueryProvider })
  expect(await screen.findByText('Сервис недоступен')).toBeVisible()
})
