import { useMutation } from '@tanstack/react-query'
import { isAxiosError } from 'axios'
import { useRef } from 'react'
import { z } from 'zod'

import {
  type Adventurer,
  collectLoot,
  type Item,
  placeOrder,
} from '@/shared/api/public/tavern'

type Operation =
  | { hero: Adventurer; item: Item; quantity: number }
  | { hero: Adventurer; gold: number }
type Attempt = Operation & { key: string }

// До преобразования в число отклоняем дроби, которые округлились бы до целого.
export const positiveAmount = z
  .string()
  .regex(/^[0-9]+$/)
  .transform(Number)
  .pipe(z.int().positive())

function newKey() {
  return Array.from(crypto.getRandomValues(new Uint8Array(16)), (byte) =>
    byte.toString(16).padStart(2, '0'),
  ).join('')
}

async function send(attempt: Attempt) {
  if ('item' in attempt) {
    const receipt = await placeOrder({
      idempotency_key: attempt.key,
      adventurer_id: attempt.hero.id,
      item_id: attempt.item.id,
      quantity: attempt.quantity,
    })
    return `Оплачено · ${receipt.total_gp} gp`
  }
  await collectLoot(attempt.hero.id, {
    idempotency_key: attempt.key,
    gold_earned: attempt.gold,
  })
  return `Зачислено · ${attempt.gold} gp`
}

function refusal(error: Error) {
  const response = isAxiosError<{ code?: string }>(error) && error.response
  if (!response || response.status >= 500) return
  switch (response.data?.code) {
    case 'out_of_stock':
      return 'Не хватает товара на складе.'
    case 'cannot_read_magic':
      return 'Свитки может читать только маг.'
    case 'not_enough_gold':
      return 'Недостаточно золота для покупки.'
    case 'idempotency_conflict':
      return 'Ключ уже использован для другой операции.'
    default:
      return 'Операция отклонена. Проверьте введённые данные.'
  }
}

export function useOperation(
  refreshHeroes: () => void,
  refreshMenu: () => void,
) {
  const inFlight = useRef(false)
  const mutation = useMutation({
    mutationFn: send,
    retry: false,
    networkMode: 'always',
    onSuccess: (_, attempt) => {
      refreshHeroes()
      if ('item' in attempt) refreshMenu()
    },
    onError: (error) => {
      if (
        isAxiosError(error) &&
        error.response?.data?.code === 'out_of_stock'
      ) {
        refreshMenu()
      }
    },
    onSettled: () => {
      inFlight.current = false
    },
  })
  const attempt = mutation.variables
  const error = mutation.isError ? refusal(mutation.error) : undefined
  const uncertain = mutation.isError && !error
  const blocked = mutation.isPending || uncertain

  function submit(next: Attempt) {
    // Защищаемся и от второго Enter до перерисовки кнопки.
    if (inFlight.current) return
    inFlight.current = true
    mutation.mutate(next)
  }

  return {
    attempt,
    blocked,
    pending: mutation.isPending,
    success: mutation.data,
    error,
    start(operation: Operation) {
      if (!blocked) submit({ ...operation, key: newKey() })
    },
    retry: uncertain && attempt ? () => submit(attempt) : undefined,
  }
}
