# alloy-php

A minimal PHP demo app instrumented with OpenTelemetry, sending traces to Grafana Cloud via [Grafana Alloy](https://grafana.com/docs/alloy/latest/).

## What it does

- Serves `GET /` and creates an OTel span for each request
- Runs two variants side-by-side: PHP 8.0 (port 8080) and PHP 8.2 (port 8082)
- Alloy collects OTLP telemetry and forwards it to Grafana Cloud

## Setup

Create `.env` file and fill in your Grafana Cloud credentials:

```env
GRAFANA_CLOUD_OTLP_ENDPOINT=https://otlp-gateway-<zone>.grafana.net/otlp
GRAFANA_CLOUD_INSTANCE_ID=<numeric instance id>
GRAFANA_CLOUD_API_KEY=<api key>
```

Find these at **grafana.com/profile/stacks** → your stack → **OpenTelemetry** tile.

## Run

```bash
docker compose up --build
```

Then hit either app:

```bash
curl http://localhost:8080
curl http://localhost:8082
```

Traces will appear in Grafana Cloud within seconds.

Service names are configured via `OTEL_SERVICE_NAME`: `hello-php-80` for PHP 8.0 and `hello-php-82` for PHP 8.2.
