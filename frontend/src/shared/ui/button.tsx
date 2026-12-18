import type { ComponentProps } from 'react'

import { cn } from '@/shared/lib/utils'

export function Button({
  className,
  type = 'button',
  ...props
}: ComponentProps<'button'>) {
  return (
    <button
      type={type}
      data-slot="button"
      className={cn(
        'inline-flex min-h-12 cursor-pointer items-center justify-center gap-3 rounded-sm bg-primary px-7 py-3 text-sm font-bold text-primary-foreground',
        'transition-[filter] hover:brightness-110 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ring',
        'disabled:cursor-wait disabled:opacity-70 [&_svg]:size-4 [&_svg]:shrink-0',
        className,
      )}
      {...props}
    />
  )
}
