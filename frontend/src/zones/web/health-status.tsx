'use client'

import { RefreshCw } from 'lucide-react'

import { useServiceHealth } from '@/shared/api/public/health'

export function HealthStatus() {
  const result = useServiceHealth()
  const busy = result.isPending || result.isFetching
  const failed = result.isError

  return (
    <>
      <p
        role="status"
        className="connection"
        data-state={busy ? 'pending' : failed ? 'error' : 'ready'}
      >
        {busy
          ? 'Проверяем связь…'
          : failed
            ? 'Сервис недоступен'
            : 'Все системы работают'}
      </p>
      <button
        type="button"
        className="docs"
        disabled={busy}
        onClick={() => void result.refetch()}
      >
        <RefreshCw
          aria-hidden="true"
          size={15}
          className={busy ? 'motion-safe:animate-spin' : undefined}
        />
        Проверить снова
      </button>
    </>
  )
}
