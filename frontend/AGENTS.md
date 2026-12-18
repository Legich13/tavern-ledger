# Next.js

Прочитать ../AGENTS.md и ../ARCHITECTURE.md. Применять vercel-react-best-practices, vercel-composition-patterns, typescript и tdd. Для компонентной библиотеки — shadcn, для запросов — tanstack-query:tanstack-query, для браузера — playwright и accessibility-a11y.

В src/app держать маршрутизацию и layout. В src/zones/web живут сценарии экрана. Общие компоненты в src/shared не импортируют зоны. Включить строгий TypeScript. Серверный рендеринг по умолчанию. Клиентская интерактивность подключается на границе потребности.
Laravel владеет /api. Браузер обращается через шлюз. Вызывать generated только через shared/api/public. Проверять расхождения через make dev-api-check. Поведение проверять через Vitest и Testing Library, критичные сценарии через Playwright.
