'use client'

import {
  Check,
  ChevronDown,
  Coins,
  Shield,
  Sparkles,
  Sword,
} from 'lucide-react'
import { useEffect, useState } from 'react'

import { type Item, useAdventurers, useMenu } from '@/shared/api/public/tavern'
import { Button } from '@/shared/ui/button'

import { LootForm } from './loot-form'
import { OrderForm } from './order-form'
import { useOperation } from './use-operation'

const classes = {
  fighter: { label: 'Воин', icon: <Shield size={19} aria-hidden="true" /> },
  wizard: { label: 'Маг', icon: <Sparkles size={19} aria-hidden="true" /> },
  rogue: { label: 'Плут', icon: <Sword size={19} aria-hidden="true" /> },
}
const categories = { potion: 'Зелье', scroll: 'Свиток', gear: 'Снаряжение' }

function ItemIcon({ item }: { item: Item }) {
  return (
    <svg
      aria-hidden="true"
      width="42"
      height="42"
      viewBox="0 0 48 48"
      fill="none"
      stroke="#edce94"
      strokeWidth="1.5"
      strokeLinejoin="round"
      strokeLinecap="round"
    >
      {item.category === 'potion' ? (
        <g transform="rotate(12 24 24)">
          <path d="M19 5h10l-1 5h-8z" fill="#996039" />
          <path d="M20 13v6a13 13 0 1 0 8 0v-6" fill="#263739" />
          <path
            d="M14 28q5-3 10 0t10 0a10.4 10.4 0 1 1-20 0Z"
            fill={item.name.includes('маны') ? '#498dcc' : '#cd5657'}
            stroke="none"
          />
          <path d="M16 30q0 4 3 6M25 31h.5M29 24h.5" stroke="#fff0cd" />
          <rect x="17" y="10" width="14" height="4" rx="1.5" fill="#755432" />
          <path d="M20 16h8m-2 0 6 4" />
        </g>
      ) : item.category === 'scroll' ? (
        <g transform="rotate(22 24 24)">
          <path d="M12 8h22v32H12z" fill="#c39959" />
          <path
            d="M12 8h23a4 4 0 0 1 0 8H12M12 40h23a4 4 0 0 0 0-8H12"
            fill="#e6bc7e"
          />
          <path
            d="M11 8q-6 4 0 8 6-4 0-8Zm0 24q-6 4 0 8 6-4 0-8Z"
            fill="#744322"
          />
          <path d="M12 23h22" strokeWidth="4" stroke="#932f2f" />
          <circle cx="24" cy="23" r="5" fill="#a74137" />
        </g>
      ) : (
        <g transform="rotate(28 24 24)">
          <path d="M20 24h8l-2 19h-4z" fill="#886039" />
          <path
            d="M17 21Q9 15 21 6q-1 5 3 7 5-6 3-11 14 10 4 19Z"
            fill="#df6d32"
          />
          <path d="M21 22q-2-4 2-7 0 2 2 3l2-5q4 6 0 9Z" fill="#ffe18c" />
          <path d="M16 21h16l-3 6H19z" fill="#664b34" />
        </g>
      )}
    </svg>
  )
}

type Operation = ReturnType<typeof useOperation>

function useFeedback({ attempt, error, pending, success, retry }: Operation) {
  // До ответа или появления индикатора оставляем предыдущий чек на месте.
  const [shown, setShown] = useState({ attempt, error, pending, success })
  useEffect(() => {
    if (!pending) return
    const timer = setTimeout(() => {
      setShown({ attempt, error, pending, success })
    }, 150)
    return () => clearTimeout(timer)
  }, [attempt, error, pending, success])

  if (
    !pending &&
    (shown.pending ||
      shown.attempt !== attempt ||
      shown.error !== error ||
      shown.success !== success)
  ) {
    setShown({ attempt, error, pending, success })
  }

  return { ...shown, retry }
}

function Feedback({ message }: { message: ReturnType<typeof useFeedback> }) {
  const { attempt, error, pending, retry, success } = message
  if (!attempt) return null
  const order = 'item' in attempt
  const details = order
    ? `${attempt.item.name} × ${attempt.quantity}`
    : `Лут · ${attempt.gold} gp`

  if (pending) return <p role="status">Отправляем запрос…</p>
  if (!success) {
    return (
      <div className="feedback">
        <p role="alert" className="error">
          {error ?? 'Ответ не получен.'} {attempt.hero.name} · {details}
        </p>
        {retry && <Button onClick={retry}>Повторить запрос</Button>}
      </div>
    )
  }
  return (
    <div role="status" aria-label={order ? 'Чек' : 'Пополнение'}>
      <p className="font-bold text-ready">{success}</p>
      <p className="text-muted-foreground">
        {attempt.hero.name} · {details}
      </p>
    </div>
  )
}

export function Counter() {
  const heroes = useAdventurers()
  const menu = useMenu()
  const [heroId, setHeroId] = useState<number>()
  const [itemId, setItemId] = useState<number>()
  const hero = heroes.data?.find((h) => h.id === heroId) ?? heroes.data?.[0]
  const item =
    itemId === undefined
      ? menu.data?.[0]
      : menu.data?.find((entry) => entry.id === itemId)
  const operation = useOperation(heroes.refetch, menu.refetch)
  const message = useFeedback(operation)
  const showOrder = message.attempt && 'item' in message.attempt
  const available = Boolean(hero) && !heroes.isError && !operation.retry
  const disabled = !available || heroes.isFetching || operation.blocked

  return (
    <div className="counter">
      <div className="customer">
        <div className="hero">
          {heroes.isPending ? (
            <p role="status">Загружаем героев…</p>
          ) : hero ? (
            <>
              <div className="min-w-0">
                <label className="caption" htmlFor="hero">
                  Герой
                </label>
                <div className="selector">
                  {classes[hero.character_class].icon}
                  <select
                    id="hero"
                    value={hero.id}
                    onChange={(event) => setHeroId(Number(event.target.value))}
                  >
                    {heroes.data?.map((entry) => (
                      <option key={entry.id} value={entry.id}>
                        {entry.name} · {classes[entry.character_class].label}
                      </option>
                    ))}
                  </select>
                  <ChevronDown size={17} aria-hidden="true" />
                </div>
              </div>
              <div>
                <span className="caption">Баланс</span>
                <output className="balance" aria-label="Баланс">
                  <Coins aria-hidden="true" size={19} />
                  {hero.gold_pieces} gp
                </output>
              </div>
            </>
          ) : !heroes.isError ? (
            <p role="status">Пока нет героев</p>
          ) : null}
          {heroes.isError && (
            <p role="alert" className="read-error">
              Нет свежих данных о героях.
              <button type="button" onClick={() => void heroes.refetch()}>
                Обновить героев
              </button>
            </p>
          )}
        </div>
        <div data-available={available}>
          <LootForm
            disabled={disabled}
            onDeposit={(gold) => hero && operation.start({ hero, gold })}
          />
          <div className="operation-result">
            {!showOrder && <Feedback message={message} />}
          </div>
        </div>
      </div>
      <div className="sale">
        <section aria-labelledby="menu">
          <h2 id="menu">Меню таверны</h2>
          {menu.isPending && <p role="status">Загружаем меню…</p>}
          {menu.isError && (
            <p role="alert" className="read-error">
              Не удалось загрузить меню.
              <button type="button" onClick={() => void menu.refetch()}>
                Обновить меню
              </button>
            </p>
          )}
          {menu.data?.length === 0 && <p role="status">Склад пуст</p>}
          <ul className="catalog">
            {menu.data?.map((entry) => (
              <li key={entry.id}>
                <button
                  type="button"
                  aria-pressed={item?.id === entry.id}
                  onClick={() => setItemId(entry.id)}
                >
                  <ItemIcon item={entry} />
                  <span>
                    <strong>{entry.name}</strong>
                    <small>
                      {categories[entry.category]} · {entry.stock} шт.
                    </small>
                  </span>
                  <span className="price">{entry.price_gp} gp</span>
                  <Check size={16} aria-hidden="true" />
                </button>
              </li>
            ))}
          </ul>
        </section>
        <div
          className="purchase"
          data-available={available && Boolean(item) && !menu.isError}
        >
          <OrderForm
            key={item?.id}
            item={item}
            disabled={disabled || menu.isFetching || menu.isError}
            onBuy={(item, quantity) => {
              setItemId(item.id)
              if (hero) operation.start({ hero, item, quantity })
            }}
          />
          <div className="operation-result">
            {showOrder && <Feedback message={message} />}
          </div>
        </div>
      </div>
    </div>
  )
}
