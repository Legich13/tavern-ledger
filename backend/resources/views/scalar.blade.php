<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Бухгалтерия таверны · API</title>
    <link rel="icon" href="/icon.svg">
</head>
<body>
<noscript><a href="/api/docs/openapi.json">Документ OpenAPI</a></noscript>
<div id="reference"></div>
<script src="/scalar.js"></script>
<script>
    Scalar.createApiReference('#reference', {
        content: {{ Js::from($spec) }},
        telemetry: false,
        withDefaultFonts: false,
        agent: { disabled: true }
    })
</script>
</body>
</html>
