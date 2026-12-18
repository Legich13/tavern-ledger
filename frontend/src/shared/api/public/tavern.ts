import { z } from 'zod'

import {
  type AdventurerResource,
  type ItemResource,
  useListAdventurers,
  useListMenu,
} from '@/shared/api/generated/client'

export { collectLoot, placeOrder } from '@/shared/api/generated/client'

const characterClass = z.enum(['fighter', 'wizard', 'rogue'])
const category = z.enum(['potion', 'scroll', 'gear'])

export type Adventurer = AdventurerResource & {
  character_class: z.infer<typeof characterClass>
}
export type Item = ItemResource & { category: z.infer<typeof category> }

const query = {
  networkMode: 'always',
  retry: false,
  refetchOnWindowFocus: false,
} as const

export function useAdventurers() {
  return useListAdventurers<Adventurer[]>({
    query: {
      ...query,
      select: ({ data }) =>
        data.map((hero) => ({
          ...hero,
          character_class: characterClass.parse(hero.character_class),
        })),
    },
  })
}

export function useMenu() {
  return useListMenu<Item[]>({
    query: {
      ...query,
      select: ({ data }) =>
        data.map((item) => ({
          ...item,
          category: category.parse(item.category),
        })),
    },
  })
}
