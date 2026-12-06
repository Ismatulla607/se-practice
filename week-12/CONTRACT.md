# Smart Campus Availability Contract

Room: A-101
Current time: 09:00
B1: 10:00-11:00
B2: 14:00-15:00

## Acceptance criteria

- SC1: Start must be in the future.
- SC2: Duration must be a whole number from 1 to 120.
- SC3: Overlapping bookings are unavailable.
- SC4: Blocked rooms are unavailable.
- SC5: Show the decision without changing bookings.
- SC6: Provide understandable feedback.

## Inputs

start, durationMinutes, roomBlocked, now, bookings.

## Outputs

isAvailable, reasonCode, message.

## Rule priority

1. invalid_time
2. past_time
3. too_long
4. room_blocked
5. overlap
6. available

## Test cases

| ID | Input | Expected |
| --- | --- | --- |
| T1 | 11:30, 60 | available |
| T2 | 10:30, 60 | overlap |
| T3 | 11:30, 60, blocked | room_blocked |
| T4 | 11:30, 0 | invalid_time |
| T5 | 11:30, 121 | too_long |
| T6 | 08:00, 30 | past_time |
| T7 | 13:00, 60 | available |
| T8 | after T1-T7 | unchanged |

## History note

This commit records the contract retrospectively.
