import { z } from 'zod'

import { useHealth } from '@/shared/api/generated/client'

const ready = z.strictObject({ status: z.literal('ok') })

export function useServiceHealth() {
  return useHealth({
    query: {
      networkMode: 'always',
      retry: false,
      refetchOnWindowFocus: false,
      select: (response) => ready.parse(response),
    },
  })
}
