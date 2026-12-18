import '@testing-library/jest-dom/vitest'

import { cleanup, render, screen, waitFor } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { http, HttpResponse } from 'msw'
import { setupServer } from 'msw/node'
import { afterAll, afterEach, beforeAll, expect, test } from 'vitest'

import { Tavern } from './tavern'

const api = 'http://gateway/api/v1'
const heroes = `${api}/adventurers`
const menu = `${api}/menu`
const orders = `${api}/orders`
const loot = `${heroes}/1/loot`
const fighter = {
  id: 1,
  name: 'Тор',
  character_class: 'fighter',
  gold_pieces: 50,
}
const mage = { id: 2, name: 'Мира', character_class: 'wizard', gold_pieces: 90 }
const potion = {
  id: 7,
  name: 'Зелье лечения',
  category: 'potion',
  price_gp: 11,
  stock: 4,
}
const scroll = {
  id: 8,
  name: 'Свиток огня',
  category: 'scroll',
  price_gp: 70,
  stock: 2,
}

const server = setupServer(
  http.get('http://gateway/api/health', () =>
    HttpResponse.json({ status: 'ok' }),
  ),
  http.get(heroes, () => HttpResponse.json({ data: [fighter, mage] })),
  http.get(menu, () => HttpResponse.json({ data: [potion, scroll] })),
)

beforeAll(() => server.listen({ onUnhandledRequest: 'error' }))
afterEach(() => {
  cleanup()
  server.resetHandlers()
})
afterAll(() => server.close())

const button = (name: string | RegExp) => screen.getByRole('button', { name })
const key = expect.stringMatching(/\S/)

async function openCounter() {
  const user = userEvent.setup()
  render(<Tavern />)
  const select = await screen.findByRole('combobox', { name: 'Герой' })
  await user.selectOptions(select, '1')
  return { user, select }
}

test('загружает оба списка параллельно и повторяет чтение после сбоя', async () => {
  const user = userEvent.setup()
  const pending = Promise.withResolvers<Response>()
  const started = new Set<string>()
  server.use(
    http.get(heroes, () => {
      started.add(heroes)
      return pending.promise
    }),
    http.get(menu, () => {
      started.add(menu)
      return HttpResponse.error()
    }),
  )
  render(<Tavern />)
  expect(screen.getByText(/Загружаем героев/)).toBeVisible()
  expect(screen.getByText(/Загружаем меню/)).toBeVisible()
  await waitFor(() => expect(started.size).toBe(2))
  pending.resolve(HttpResponse.json({ data: [fighter] }))
  const retry = await screen.findByRole('button', { name: 'Обновить меню' })
  server.resetHandlers()
  await user.click(retry)
  expect(
    await screen.findByRole('button', { name: /Зелье лечения/ }),
  ).toBeVisible()
})

test('считает скидку, блокирует двойную покупку и показывает сумму из чека', async () => {
  const pending = Promise.withResolvers<Response>()
  const posted: unknown[] = []
  server.use(
    http.post(orders, async ({ request }) => {
      posted.push(await request.json())
      return pending.promise
    }),
  )
  const { user, select } = await openCounter()
  await user.selectOptions(select, '2')
  expect(select).toHaveDisplayValue(/Мира.*Маг/i)
  expect(screen.getByLabelText('Баланс')).toHaveTextContent('90 gp')
  const item = await screen.findByRole('button', { name: /Зелье лечения/ })
  expect(item).toHaveTextContent('11 gp')
  expect(item).toHaveTextContent('4 шт.')
  await user.click(item)
  const quantity = screen.getByRole('spinbutton', { name: 'Количество' })
  const total = screen.getByLabelText('К оплате')
  await user.clear(quantity)
  await user.type(quantity, '2')
  expect(total).toHaveTextContent('22 gp')
  await user.click(button('Увеличить количество'))
  expect(total).toHaveTextContent('30 gp')
  await user.click(button('Уменьшить количество'))
  expect(total).toHaveTextContent('22 gp')
  await user.clear(quantity)
  await user.type(quantity, '3')
  expect(total).toHaveTextContent('30 gp')
  const submit = button('Купить')
  await user.keyboard('{Enter}{Enter}')
  await waitFor(() => expect(submit).toBeDisabled())
  await user.click(submit)
  server.use(
    http.get(heroes, () =>
      HttpResponse.json({ data: [fighter, { ...mage, gold_pieces: 59 }] }),
    ),
    http.get(menu, () =>
      HttpResponse.json({ data: [{ ...potion, stock: 1 }] }),
    ),
  )
  pending.resolve(HttpResponse.json({ status: 'paid', total_gp: 31 }))
  const receipt = await screen.findByRole('status', { name: 'Чек' })
  expect(receipt).toHaveTextContent('31 gp')
  await waitFor(() => {
    expect(screen.getByLabelText('Баланс')).toHaveTextContent('59 gp')
    expect(button(/Зелье лечения/)).toHaveTextContent('1 шт.')
  })
  expect(posted).toEqual([
    { adventurer_id: 2, item_id: 7, quantity: 3, idempotency_key: key },
  ])
})

test('не теряет точность при расчёте большой партии', async () => {
  const { user } = await openCounter()
  await user.click(await screen.findByRole('button', { name: /Зелье лечения/ }))
  const quantity = screen.getByRole('spinbutton', { name: 'Количество' })
  await user.clear(quantity)
  await user.type(quantity, '9007199254740991')
  expect(
    screen.getByLabelText('К оплате').textContent?.replace(/\s/g, ''),
  ).toBe('89171272621935811gp')
})

test('отклоняет ноль, дробное и небезопасное число в обеих формах', async () => {
  let sent = 0
  server.use(
    http.post('*', () => {
      sent++
      return HttpResponse.error()
    }),
  )
  const { user } = await openCounter()
  await user.click(await screen.findByRole('button', { name: /Зелье лечения/ }))
  for (const [name, submit] of [
    ['Количество', 'Купить'],
    ['Золото', 'Сдать лут'],
  ] as const) {
    const input = screen.getByRole('spinbutton', { name })
    for (const value of ['0', '1.5', '9007199254740992']) {
      await user.clear(input)
      await user.type(input, value)
      await user.click(button(submit))
      await waitFor(() => expect(input).toBeInvalid())
    }
  }
  expect(sent).toBe(0)
})

test.each(['2.9999999999999999', '4503599627370496.5', '5.0000000000000001'])(
  'не округляет дробь %s до целого при расчёте и отправке',
  async (value) => {
    const posted: unknown[] = []
    server.use(
      http.post('*', async ({ request }) => {
        posted.push(await request.json())
        return HttpResponse.json({}, { status: 422 })
      }),
    )
    const { user } = await openCounter()
    const item = await screen.findByRole('button', { name: /Зелье лечения/ })
    await user.click(item)
    const quantity = screen.getByRole('spinbutton', { name: 'Количество' })
    const gold = screen.getByRole('spinbutton', { name: 'Золото' })
    await user.clear(quantity)
    await user.type(quantity, value)
    await user.click(button('Купить'))
    await user.type(gold, value)
    await user.click(button('Сдать лут'))
    expect(posted).toEqual([])
    expect(screen.getByLabelText('К оплате')).toHaveTextContent('—')
    expect(quantity).toHaveAttribute('aria-invalid', 'true')
    expect(gold).toHaveAttribute('aria-invalid', 'true')
  },
)

test('показывает три отказа, создаёт новые ключи и обновляет остаток', async () => {
  const failures = [
    { code: 'cannot_read_magic', status: 403 },
    { code: 'not_enough_gold', status: 400 },
    { code: 'out_of_stock', status: 409 },
  ]
  const keys = new Set<string>()
  server.use(
    http.post<Record<string, never>, { idempotency_key: string }>(
      orders,
      async ({ request }) => {
        const data = await request.json()
        keys.add(data.idempotency_key)
        const failure = failures.shift()
        if (!failure) throw new Error('Лишняя покупка')
        return HttpResponse.json(
          { code: failure.code },
          { status: failure.status },
        )
      },
    ),
  )
  const { user, select } = await openCounter()
  await user.click(await screen.findByRole('button', { name: /Свиток огня/ }))
  await user.click(button('Купить'))
  expect(await screen.findByRole('alert')).toHaveTextContent(
    'Свитки может читать только маг',
  )
  await user.selectOptions(select, '2')
  await user.click(button(/Зелье лечения/))
  expect(screen.getByRole('alert')).toHaveTextContent('Тор · Свиток огня × 1')
  await user.click(button('Купить'))
  expect(await screen.findByText(/Недостаточно золота/)).toBeVisible()
  server.use(http.get(menu, () => HttpResponse.json({ data: [scroll] })))
  await user.click(button('Купить'))
  expect(await screen.findByText(/Не хватает товара/)).toBeVisible()
  await waitFor(() =>
    expect(screen.queryByRole('button', { name: /Зелье лечения/ })).toBeNull(),
  )
  expect(button('Купить')).toBeDisabled()
  expect(keys.size).toBe(3)
})

test('повторяет исходный заказ после смены героя и товара', async () => {
  const posted: unknown[] = []
  server.use(
    http.post(orders, async ({ request }) => {
      posted.push(await request.json())
      return posted.length === 1
        ? HttpResponse.error()
        : HttpResponse.json({ status: 'paid', total_gp: 11 })
    }),
  )
  const { user, select } = await openCounter()
  await user.click(await screen.findByRole('button', { name: /Зелье лечения/ }))
  await user.click(button('Купить'))
  const retry = await screen.findByRole('button', { name: 'Повторить запрос' })
  await user.selectOptions(select, '2')
  await user.click(button(/Свиток огня/))
  expect(posted).toEqual([
    { adventurer_id: 1, item_id: 7, quantity: 1, idempotency_key: key },
  ])
  await user.click(retry)
  expect(await screen.findByRole('status', { name: 'Чек' })).toHaveTextContent(
    '11 gp',
  )
  expect(posted).toEqual([posted[0], posted[0]])
})

test('при пустом складе сдаёт лут и повторяет тот же запрос после потери связи', async () => {
  const pending = Promise.withResolvers<Response>()
  const posted: unknown[] = []
  server.use(
    http.get(menu, () => HttpResponse.json({ data: [] })),
    http.post(loot, async ({ request }) => {
      posted.push(await request.json())
      return posted.length === 1 ? HttpResponse.error() : pending.promise
    }),
  )
  const { user, select } = await openCounter()
  expect(await screen.findByText(/Склад пуст/)).toBeVisible()
  const input = screen.getByRole('spinbutton', { name: 'Золото' })
  await user.type(input, '18')
  await user.click(button('Сдать лут'))
  const retry = await screen.findByRole('button', { name: 'Повторить запрос' })
  await user.selectOptions(select, '2')
  expect(posted).toEqual([{ idempotency_key: key, gold_earned: 18 }])
  await user.click(retry)
  await waitFor(() => expect(posted).toHaveLength(2))
  expect(button('Сдать лут')).toBeDisabled()
  await user.click(button('Сдать лут'))
  server.use(
    http.get(heroes, () =>
      HttpResponse.json({ data: [{ ...fighter, gold_pieces: 68 }, mage] }),
    ),
  )
  pending.resolve(HttpResponse.json({ adventurer_id: 1, gold_pieces: 68 }))
  await waitFor(() => expect(button('Сдать лут')).toBeEnabled())
  await user.selectOptions(select, '1')
  await waitFor(() =>
    expect(screen.getByLabelText('Баланс')).toHaveTextContent('68 gp'),
  )
  expect(posted).toEqual([posted[0], posted[0]])
})

test('сохраняет чек при сбое чтения и повторяет только загрузку меню', async () => {
  let sent = 0
  const { user } = await openCounter()
  await user.click(await screen.findByRole('button', { name: /Зелье лечения/ }))
  server.use(
    http.post(orders, () => {
      sent++
      return HttpResponse.json({ status: 'paid', total_gp: 11 })
    }),
    http.get(menu, () => HttpResponse.error()),
  )
  await user.click(button('Купить'))
  const retry = await screen.findByRole('button', { name: 'Обновить меню' })
  expect(screen.getByRole('status', { name: 'Чек' })).toHaveTextContent('11 gp')
  expect(screen.queryByRole('button', { name: 'Повторить запрос' })).toBeNull()
  server.use(http.get(menu, () => HttpResponse.json({ data: [scroll] })))
  await user.click(retry)
  await waitFor(() =>
    expect(screen.queryByRole('button', { name: /Зелье лечения/ })).toBeNull(),
  )
  expect(button('Купить')).toBeDisabled()
  expect(screen.getByRole('status', { name: 'Чек' })).toHaveTextContent('11 gp')
  expect(sent).toBe(1)
})
