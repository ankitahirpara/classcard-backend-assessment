# Part 2: Queue Race Conditions

## Problem
Jobs update user balances when invoices are created, updated, or deleted.  
With multiple Laravel servers and workers, jobs for the same user may be processed **out of order**, leading to incorrect balances.  

Example:  
- Job A (Invoice Created) is dispatched first.  
- Job B (Invoice Deleted) is dispatched second.  
- On one server, Job B executes **before** Job A, leaving the user’s balance inconsistent.  

---

## Solution A: Partitioned Queues + Sequence Numbers (Implemented)

### Approach
- Partition queues by `user_id % N` (e.g., 8 partitions).  
- Each partition is consumed by **exactly one worker** → preserves ordering per user.  
- Attach a **sequence number** to each event; Redis stores the **expected sequence**.  
- If a job arrives too early, it requeues itself with a small delay.  
- Use a **Redis lock per user** to prevent concurrent balance recalculations.  
- Make the job **idempotent**: recalculate balance from authoritative invoices, not diffs.  


for this i have made UpdateBalanceJob .


setup

php artisan queue:work redis --queue=user-partition-0
php artisan queue:work redis --queue=user-partition-1
...
php artisan queue:work redis --queue=user-partition-7
