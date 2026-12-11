import { describe, expect, it } from 'vitest';
import { bookings, checkAvailability } from './contract';

describe('Week 13 duration feedback regression', () => {
  it('C3: 121 minutes is too_long and says the limit', () => {
    const result = checkAvailability('11:30', 121, false, '09:00');
    expect(result.reasonCode).toBe('too_long');
    expect(result.isAvailable).toBe(false);
    expect(result.message).toContain('121');
    expect(result.message).toContain('120');
    expect(result.message).toMatch(/choose 120 minutes or less/i);
  });
  it('C2: exactly 120 minutes remains available', () => {
    const result = checkAvailability('11:30', 120, false, '09:00');
    expect(result.reasonCode).toBe('available');
    expect(result.isAvailable).toBe(true);
  });
  it('C7: checking a request does not mutate the existing bookings', () => {
    const before = JSON.stringify(bookings);
    checkAvailability('11:30', 121, false, '09:00');
    expect(JSON.stringify(bookings)).toBe(before);
  });
});
