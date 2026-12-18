import { defineConfig } from 'orval'

const output =
  process.env.ORVAL_CHECK === '1' ? '.generated-check' : 'generated'

export default defineConfig({
  tavern: {
    input: process.env.ORVAL_INPUT_URL ?? '/tmp/orval-openapi.json',
    output: {
      target: `./src/shared/api/${output}/client.ts`,
      mode: 'single',
      client: 'react-query',
      httpClient: 'axios',
      override: {
        mutator: { path: './src/shared/api/http.ts', name: 'request' },
      },
    },
  },
})
