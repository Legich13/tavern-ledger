import '@fontsource/cormorant-garamond/cyrillic-600.css'
import '@fontsource-variable/manrope/index.css'
import './globals.css'

import type { Metadata } from 'next'
import type { ReactNode } from 'react'

export const metadata: Metadata = {
  title: 'Таверна «У Одноглазого Бехолдера»',
  description: 'Меню таверны, покупки героев и сдача лута за золотые монеты.',
}

export default function RootLayout({ children }: { children: ReactNode }) {
  return (
    <html lang="ru">
      <body>{children}</body>
    </html>
  )
}
