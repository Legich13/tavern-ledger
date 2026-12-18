FROM node:24-alpine AS base
WORKDIR /app
ENV NEXT_TELEMETRY_DISABLED=1
COPY package.json ./
RUN corepack enable && corepack install

FROM base AS deps
COPY pnpm-lock.yaml ./
RUN pnpm install --frozen-lockfile

FROM deps AS dev
COPY . .
CMD ["pnpm", "dev"]

FROM dev AS builder
RUN pnpm build

FROM mcr.microsoft.com/playwright:v1.59.1-noble AS e2e
WORKDIR /app
COPY --from=deps /app/node_modules ./node_modules
COPY package.json playwright.config.ts ./
COPY tests ./tests
CMD ["node", "node_modules/@playwright/test/cli.js", "test"]

FROM node:24-alpine AS scalar
ADD --checksum=sha256:79d8c304dd6efdaa32f9498fd67b10926d0a52b2f7676f521620d9f755f81cf0 https://registry.npmjs.org/@scalar/api-reference/-/api-reference-1.88.2.tgz /tmp/scalar.tgz
RUN tar -xzOf /tmp/scalar.tgz package/dist/browser/standalone.js > /scalar.js

FROM node:24-alpine AS runner
WORKDIR /app
ENV NODE_ENV=production NEXT_TELEMETRY_DISABLED=1 HOSTNAME=0.0.0.0 PORT=3000
COPY --from=builder --chown=node:node /app/.next/standalone ./
COPY --from=builder --chown=node:node /app/.next/static ./.next/static
COPY --from=builder --chown=node:node /app/public ./public
COPY --from=scalar --chown=node:node /scalar.js ./public/scalar.js
USER node
EXPOSE 3000
CMD ["node", "server.js"]
