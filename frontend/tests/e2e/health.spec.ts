import { expect, test } from '@playwright/test'

test('проверяет связь с таверной через шлюз и повторяет запрос с клавиатуры', async ({
  page,
}) => {
  const response = () => page.waitForResponse('**/api/health')
  const initial = response()
  await page.goto('/')
  expect((await initial).status()).toBe(200)
  await expect(page.getByRole('heading', { level: 1 })).toHaveText(
    'У Одноглазого Бехолдера',
  )
  const diagnostics = page.getByRole('region', { name: 'Диагностика' })
  const status = diagnostics.getByRole('status')
  await expect(status).toContainText('Все системы работают')
  const check = diagnostics.getByRole('button', { name: 'Проверить снова' })
  await check.scrollIntoViewIfNeeded()
  await expect(check).toBeInViewport()
  await check.focus()
  await expect(check).toBeFocused()
  const repeat = response()
  await page.keyboard.press('Enter')
  expect(await (await repeat).json()).toEqual({ status: 'ok' })
  await expect(status).toContainText('Все системы работают')
  await expect(check).toBeEnabled()

  const overflow = await page.evaluate(
    () => document.documentElement.scrollWidth > window.innerWidth,
  )
  expect(overflow).toBe(false)
})

test('открывает локальный справочник API', async ({ page }) => {
  const errors: string[] = []
  page.on('pageerror', (error) => errors.push(error.message))
  await page.goto('/')
  const script = page.waitForResponse('**/scalar.js')
  await page
    .getByRole('region', { name: 'Диагностика' })
    .getByRole('link', { name: 'Документация API' })
    .click()
  expect((await script).status()).toBe(200)
  const reference = page.locator('#reference')
  await expect(reference).toContainText('/health')
  // Scalar загружает следующие разделы по мере прокрутки.
  await reference
    .getByText('/v1/adventurers/{id}/loot')
    .first()
    .scrollIntoViewIfNeeded()
  await expect(reference).toContainText('/v1/orders')
  expect(errors).toEqual([])
})
