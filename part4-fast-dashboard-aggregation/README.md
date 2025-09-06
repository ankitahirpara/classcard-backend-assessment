# Part 4: Fast Dashboard Aggregation

## Problem

We want to render a **per-branch dashboard** with these metrics:
- Total revenue this month
- Total unpaid invoices
- New users this month
- Session attendance breakdown

### Challenges
- High data volume (invoices, users, sessions).
- 100+ branches accessing dashboards concurrently.
- Need to avoid slow repeated queries.

---

##  Optimized Queries
 generate metrics using **aggregate queries with proper indexing**.

CREATE INDEX idx_invoices_tenant_branch_status ON invoices(tenant_id, branch_id, status, created_at);
CREATE INDEX idx_users_tenant_branch ON users(tenant_id, branch_id, created_at);
CREATE INDEX idx_attendances_tenant_branch ON attendances(tenant_id, branch_id, status, created_at);

## Caching Strategy
dashboards are read-heavy, we can cache results in Redis for short TTLs.
created `DashboardService` for 


## Pre-warming the cache for 100+ branches so dashboards load instantly.
Created  Command `PrewarmDashboardCache` and run dashboard:prewarm by creating job at every 5 Minute or preferred time interval.
