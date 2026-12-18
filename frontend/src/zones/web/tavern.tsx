import { ArrowUpRight } from 'lucide-react'
import Image from 'next/image'

import { QueryProvider } from '@/shared/providers/query-provider'

import { Counter } from './counter'
import { HealthStatus } from './health-status'

export function Tavern() {
  return (
    <main className="tavern">
      <div className="landscape">
        <Image src="/tavern.webp" alt="" fill preload unoptimized />
      </div>
      <div className="signboard">
        <header className="sign">
          <Image
            src="/icon.svg"
            alt=""
            width={88}
            height={88}
            className="emblem"
            unoptimized
          />
          <div>
            <p className="eyebrow">Таверна</p>
            <h1>У Одноглазого Бехолдера</h1>
          </div>
        </header>
        <QueryProvider>
          <Counter />
          <section className="diagnostics" aria-label="Диагностика">
            <HealthStatus />
            <a className="docs" href="/scalar">
              Документация API
              <ArrowUpRight aria-hidden="true" className="size-4" />
            </a>
          </section>
        </QueryProvider>
      </div>
    </main>
  )
}
