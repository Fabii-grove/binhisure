# BinhiSure Database Migration

Use portable PostgreSQL through `DATABASE_URL`.

Supabase migration path:

1. Create a Supabase project.
2. Set `DATABASE_URL`.
3. Run Laravel migrations.
4. Load fictional seed companies, lots, labs, test results, retailers, and scans.
5. Configure storage adapter for certificates and claim evidence.
6. Keep Laravel policies and backend authorization as the source of truth.
