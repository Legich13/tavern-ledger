import { defineConfig, globalIgnores } from 'eslint/config'
import nextVitals from 'eslint-config-next/core-web-vitals'
import nextTypescript from 'eslint-config-next/typescript'
import prettier from 'eslint-config-prettier/flat'
import simpleImportSort from 'eslint-plugin-simple-import-sort'

export default defineConfig([
  ...nextVitals,
  ...nextTypescript,
  {
    files: ['**/*.{ts,tsx}'],
    plugins: { 'simple-import-sort': simpleImportSort },
    rules: {
      '@typescript-eslint/no-unused-vars': [
        'error',
        { argsIgnorePattern: '^_', varsIgnorePattern: '^_' },
      ],
      'import/newline-after-import': 'error',
      'simple-import-sort/imports': 'error',
      'simple-import-sort/exports': 'error',
      'import/no-restricted-paths': [
        'error',
        {
          zones: [
            {
              target: './src/shared',
              from: ['./src/app', './src/zones'],
              message: 'Общие модули не должны зависеть от страниц и зон.',
            },
            {
              target: ['./src/app', './src/zones'],
              from: './src/shared/api',
              except: ['./public'],
              message: 'Используйте публичный клиент из shared/api/public.',
            },
          ],
        },
      ],
    },
  },
  prettier,
  globalIgnores([
    '.next/**',
    '.pnpm-store/**',
    'coverage/**',
    'dist/**',
    'next-env.d.ts',
    'playwright-report/**',
    'test-results/**',
    'src/shared/api/.generated-check/**',
    'src/shared/api/generated/**',
  ]),
])
