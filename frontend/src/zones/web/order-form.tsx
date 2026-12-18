import { zodResolver } from '@hookform/resolvers/zod'
import { Minus, Plus, ShoppingBag } from 'lucide-react'
import { useForm, useWatch } from 'react-hook-form'
import { z } from 'zod'

import type { Item } from '@/shared/api/public/tavern'
import { Button } from '@/shared/ui/button'

import { positiveAmount } from './use-operation'

const order = z.object({ quantity: positiveAmount })

type Props = {
  item: Item | undefined
  disabled: boolean
  onBuy: (item: Item, quantity: number) => void
}

export function OrderForm({ item, disabled, onBuy }: Props) {
  const { control, register, setValue, handleSubmit, formState } = useForm({
    resolver: zodResolver(order),
    defaultValues: { quantity: '1' },
  })
  const raw = useWatch({ control, name: 'quantity' })
  const quantity = positiveAmount.safeParse(raw).data ?? 0
  const gross = item ? BigInt(quantity) * BigInt(item.price_gp) : 0n
  const discounted = quantity >= 3 && gross > 0n
  const total = discounted ? gross - gross / 10n : gross
  const invalid = Boolean(formState.errors.quantity)

  function change(step: number) {
    setValue('quantity', String(quantity + step), { shouldValidate: true })
  }

  return (
    <form
      aria-labelledby="purchase"
      noValidate
      onSubmit={handleSubmit(({ quantity }) => {
        if (item && !disabled) onBuy(item, quantity)
      })}
    >
      <h2 id="purchase">Покупка</h2>
      <p className="choice">{item?.name ?? 'Выберите товар в меню'}</p>
      <div className="stepper-row" data-invalid={invalid}>
        <label htmlFor="quantity">Количество</label>
        <div className="stepper">
          <button
            type="button"
            aria-label="Уменьшить количество"
            disabled={!item || quantity <= 1}
            onClick={() => change(-1)}
          >
            <Minus aria-hidden="true" size={16} />
          </button>
          <input
            id="quantity"
            type="number"
            inputMode="numeric"
            min={1}
            max={Number.MAX_SAFE_INTEGER}
            disabled={!item}
            aria-invalid={invalid}
            aria-describedby={invalid ? 'quantity-error' : 'discount'}
            {...register('quantity')}
          />
          <button
            type="button"
            aria-label="Увеличить количество"
            disabled={!item || quantity >= Number.MAX_SAFE_INTEGER}
            onClick={() => change(1)}
          >
            <Plus aria-hidden="true" size={16} />
          </button>
        </div>
      </div>
      {invalid && (
        <p className="error" id="quantity-error" role="alert">
          Введите целое количество от 1 до {Number.MAX_SAFE_INTEGER}.
        </p>
      )}
      <p id="discount" className="discount" data-applied={discounted}>
        {discounted ? 'Применена скидка 10%' : 'Скидка 10% от 3 шт.'}
      </p>
      <div className="total">
        К оплате
        <output aria-label="К оплате">
          {total > 0n ? `${total} gp` : '—'}
        </output>
      </div>
      <Button type="submit" className="w-full" disabled={disabled || !item}>
        <ShoppingBag aria-hidden="true" data-icon="inline-start" />
        Купить
      </Button>
    </form>
  )
}
