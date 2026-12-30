# Manual test plan

Run after importing the database and creating the first admin. Record actual outcomes before submitting.

| ID | Test | Steps | Expected result |
|---|---|---|---|
| T01 | Customer registration | Register with valid name/email/phone/password | Account is created and customer dashboard opens |
| T02 | Duplicate email | Register another account with same email | Registration is rejected |
| T03 | Customer login | Sign in with correct credentials | Customer dashboard opens |
| T04 | Invalid login | Enter wrong password | Access denied |
| T05 | Add product | Owner creates a product with SKU and points | Product appears in product list |
| T06 | Duplicate SKU | Add another product with existing SKU | Duplicate is rejected |
| T07 | Generate codes | Owner generates a batch of 10 | Ten unique codes are displayed once |
| T08 | Redeem valid code | Customer enters a generated code | Product points are added to ledger |
| T09 | Reuse code | Same or another customer enters used code | Rejected; no extra points |
| T10 | Invalid code | Enter random code | Rejected |
| T11 | Concurrent code claim | Two sessions submit same code near-simultaneously | Only one claim succeeds |
| T12 | Add reward | Owner creates reward with stock and point cost | Reward appears in customer catalogue |
| T13 | Insufficient points | Customer tries to redeem costly reward | Redeem action is disabled / request rejected |
| T14 | Reward stock | Customer redeems last available item | Stock decreases by one |
| T15 | Owner fulfilment | Owner updates a reward request status | Status appears in customer history |
| T16 | CSRF | Submit POST without valid token | Server returns HTTP 419 |

## Result record

| Test ID | Pass/Fail | Actual result | Date |
|---|---|---|---|
| T01–T16 | Pending | Run each test and record evidence. | — |

Automated tests are not included; this is a documented manual test plan.
