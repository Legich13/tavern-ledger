import { zodResolver } from '@hookform/resolvers/zod'
import { HandCoins } from 'lucide-react'
import { useForm } from 'react-hook-form'
import { z } from 'zod'

import { Button } from '@/shared/ui/button'

import { positiveAmount } from './use-operation'

const loot = z.object({ gold: positiveAmount })

type Props = {
  disabled: boolean
  onDeposit: (gold: number) => void
}

export function LootForm({ disabled, onDeposit }: Props) {
  const { register, handleSubmit, formState } = useForm({
    resolver: zodResolver(loot),
  })
  const invalid = Boolean(formState.errors.gold)

  return (
    <form
      className="loot"
      aria-label="Сдача лута"
      noValidate
      onSubmit={handleSubmit(({ gold }) => {
        if (!disabled) onDeposit(gold)
      })}
    >
      <label htmlFor="gold" className="caption">
        Золото
      </label>
      <div className="loot-controls" data-invalid={invalid}>
        <input
          id="gold"
          type="number"
          inputMode="numeric"
          min={1}
          max={Number.MAX_SAFE_INTEGER}
          placeholder="0 gp"
          aria-invalid={invalid}
          aria-describedby={invalid ? 'gold-error' : undefined}
          {...register('gold')}
        />
        <Button type="submit" disabled={disabled}>
          <HandCoins aria-hidden="true" data-icon="inline-start" />
          Сдать лут
        </Button>
      </div>
      {invalid && (
        <p className="error" id="gold-error" role="alert">
          Введите целую сумму от 1 до {Number.MAX_SAFE_INTEGER} gp.
        </p>
      )}
    </form>
  )
}
