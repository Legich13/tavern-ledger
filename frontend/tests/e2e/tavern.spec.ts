import { expect, type Page, test } from '@playwright/test'

async function checkAccount(
  page: Page,
  hero: number,
  item: number,
  gold: number,
  stock: number,
) {
  const [heroes, menu] = await Promise.all([
    page.request.get('/api/v1/adventurers'),
    page.request.get('/api/v1/menu'),
  ])
  expect(await heroes.json()).toEqual({
    data: expect.arrayContaining([
      expect.objectContaining({ id: hero, gold_pieces: gold }),
    ]),
  })
  expect(await menu.json()).toEqual({
    data: expect.arrayContaining([
      expect.objectContaining({ id: item, stock }),
    ]),
  })
}

test('покупка трёх зелий со скидкой обновляет баланс и остаток', async ({
  page,
}, testInfo) => {
  const { hero, item, name, gold, stock } =
    testInfo.project.name === 'desktop'
      ? { hero: 2, item: 1, name: 'Зелье лечения', gold: 120, stock: 12 }
      : { hero: 3, item: 2, name: 'Зелье маны', gold: 90, stock: 8 }

  await page.goto('/')
  const selector = page.getByRole('combobox', { name: 'Герой' })
  await expect(selector).toBeVisible()
  await selector.selectOption(String(hero))
  const balance = page.getByLabel('Баланс')
  const potion = page.getByRole('button', { name })
  await expect(balance).toHaveText(`${gold} gp`)
  await expect(potion).toContainText(`${stock} шт.`)
  await potion.click()
  await page.getByRole('spinbutton', { name: 'Количество' }).fill('3')
  await expect(page.getByLabel('К оплате')).toHaveText('30 gp')

  const order = page.waitForResponse('**/api/v1/orders')
  await page.getByRole('button', { name: 'Купить' }).click()
  const response = await order
  expect(response.status()).toBe(200)
  expect(await response.json()).toEqual({ status: 'paid', total_gp: 30 })
  await expect(page.getByRole('status', { name: 'Чек' })).toContainText('30 gp')
  await expect(balance).toHaveText(`${gold - 30} gp`)
  await expect(potion).toContainText(`${stock - 3} шт.`)
  await checkAccount(page, hero, item, gold - 30, stock - 3)
})

test('воин видит отказ 403 и сохраняет золото при попытке купить свиток', async ({
  page,
}) => {
  await page.goto('/')
  const selector = page.getByRole('combobox', { name: 'Герой' })
  await expect(selector).toBeVisible()
  await selector.selectOption('1')
  const balance = page.getByLabel('Баланс')
  const scroll = page.getByRole('button', { name: /Свиток Огненного шара/ })
  await expect(balance).toHaveText('75 gp')
  await expect(scroll).toContainText('5 шт.')
  await scroll.click()
  await page.getByRole('spinbutton', { name: 'Количество' }).fill('1')

  const order = page.waitForResponse('**/api/v1/orders')
  await page.getByRole('button', { name: 'Купить' }).click()
  const response = await order
  expect(response.status()).toBe(403)
  expect(await response.json()).toEqual({ code: 'cannot_read_magic' })
  await expect(
    page
      .getByRole('alert')
      .filter({ hasText: 'Свитки может читать только маг' }),
  ).toBeVisible()
  await expect(balance).toHaveText('75 gp')
  await expect(scroll).toContainText('5 шт.')
  await checkAccount(page, 1, 3, 75, 5)
})

test('касса не мигает при повторе и чередовании покупки и сдачи лута', async ({
  page,
}) => {
  await page.clock.install({ time: new Date('2026-01-01T12:00:00Z') })
  await page.goto('/')
  const buy = page.getByRole('button', { name: 'Купить' })
  const deposit = page.getByRole('button', { name: 'Сдать лут' })
  const waiting = page.getByText('Отправляем запрос…')
  await expect(buy).toBeEnabled()
  await page.getByRole('spinbutton', { name: 'Золото' }).fill('10')
  await page.evaluate(() => document.fonts.ready)

  const positions = () =>
    page.evaluate(() =>
      Array.from(
        document.querySelectorAll(
          'h1, #menu, button[type=submit], .diagnostics',
        ),
        (element) => element.getBoundingClientRect().top + window.scrollY,
      ),
    )
  const initial = await positions()
  expect(initial).toHaveLength(5)
  async function checkLayout() {
    const current = await positions()
    expect(current).toHaveLength(initial.length)
    for (const [index, top] of initial.entries()) {
      expect(Math.abs(current[index]! - top)).toBeLessThanOrEqual(1)
    }
    await expect(buy).toHaveCSS('opacity', '1')
    await expect(deposit).toHaveCSS('opacity', '1')
  }

  let response: PromiseWithResolvers<void>
  await page.route(/\/(orders|loot)$/, async (route) => {
    await response.promise
    await route.fulfill({
      json: route.request().url().endsWith('/orders')
        ? { status: 'paid', total_gp: 11 }
        : { adventurer_id: 1, gold_pieces: 85 },
    })
  })

  const actions = [buy, buy, deposit, deposit, buy]
  for (const [index, button] of actions.entries()) {
    response = Promise.withResolvers<void>()
    await page.clock.pauseAt(new Date(Date.UTC(2026, 0, 1, 12, index + 1)))
    const sent = page.waitForRequest(button === buy ? '**/orders' : '**/loot')
    await button.click()
    await sent
    await page.clock.runFor(1)
    await expect(buy).toBeDisabled()
    await expect(deposit).toBeDisabled()
    await page.clock.runFor(99)
    await checkLayout()
    await expect(waiting).toBeHidden()
    if (index > 0) {
      const name = actions[index - 1] === buy ? 'Чек' : 'Пополнение'
      await expect(page.getByRole('status', { name })).toBeVisible()
    }
    if (index % 2 === 1) {
      await page.clock.runFor(49)
      await expect(waiting).toBeHidden()
      await page.clock.runFor(2)
      await expect(waiting).toBeVisible()
      await checkLayout()
    }
    await page.clock.resume()
    response.resolve()
    const name = button === buy ? 'Чек' : 'Пополнение'
    await expect(page.getByRole('status', { name })).toBeVisible()
    await expect(buy).toBeEnabled()
    await expect(waiting).toBeHidden()
    await checkLayout()
  }
})
