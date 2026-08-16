# BinhiSure Deployment

The Expo mobile app, Vite admin app, Laravel API, queue worker, and optional Stellar service deploy as separate components. PostgreSQL is configured through `DATABASE_URL`; Redis is configured through `REDIS_URL`.

Mainnet deployment must be disabled by default and controlled only through environment variables.
