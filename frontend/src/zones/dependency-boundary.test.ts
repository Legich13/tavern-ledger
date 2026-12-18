// @vitest-environment node
import { readFileSync } from 'node:fs'
import { posix } from 'node:path'

import { ESLint } from 'eslint'
import ts from 'typescript'
import { expect, test } from 'vitest'

test('общие модули не зависят от зоны, доступ к API идёт через public', () => {
  const files = ts.sys.readDirectory('src', ['.ts', '.tsx'])
  const violations: string[] = []
  for (const file of files) {
    const source = readFileSync(file, 'utf8')
    for (const { fileName } of ts.preProcessFile(source).importedFiles) {
      const target = fileName.startsWith('.')
        ? posix.join(posix.dirname(file), fileName)
        : fileName.replace(/^@\//, 'src/')

      const invalidOwner =
        file.startsWith('src/shared/') && /^src\/(app|zones)\//.test(target)
      const bypassesWrapper =
        /^src\/(app|zones)\//.test(file) &&
        target.startsWith('src/shared/api/') &&
        !target.startsWith('src/shared/api/public/')

      if (invalidOwner || bypassesWrapper)
        violations.push(`${file} → ${target}`)
    }
  }
  expect(violations).toEqual([])
})

const eslint = new ESLint()

test.each([
  ['src/shared/ui/button.tsx', '@/zones/web/tavern'],
  ['src/shared/ui/button.tsx', '../../app/page'],
  ['src/app/page.tsx', '@/shared/api/generated/client'],
  ['src/zones/web/tavern.tsx', '../../shared/api/http'],
])('ESLint запрещает файлу %s импортировать %s', async (filePath, target) => {
  const [result] = await eslint.lintText(`import '${target}'`, { filePath })
  expect(result?.messages).toContainEqual(
    expect.objectContaining({
      ruleId: 'import/no-restricted-paths',
      severity: 2,
    }),
  )
})

test('ESLint разрешает экрану обращаться к публичному клиенту', async () => {
  const [result] = await eslint.lintText(
    "import '@/shared/api/public/health'",
    {
      filePath: 'src/zones/web/tavern.tsx',
    },
  )
  expect(result?.messages).toEqual([])
})

test('ESLint сортирует импорты и экспорты при автоисправлении', async () => {
  const [result] = await new ESLint({ fix: true }).lintText(
    "import { useState, useRef } from 'react'\nexport { useState, useRef }\n",
    { filePath: 'src/shared/lib/utils.ts' },
  )
  expect(result?.output).toMatch(
    /import { useRef, *useState } from 'react'\n\nexport { useRef, *useState }/,
  )
})
