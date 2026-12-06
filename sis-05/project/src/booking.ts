type Interval = {
  start: number;
  end: number;
};

type BookingInput = {
  start: number;
  end: number;
  now: number;
  blocked: boolean;
  bookings: Interval[];
};

export type AvailabilityReason =
  | 'available' | 'invalid_time' | 'past_time' | 'too_long' | 'room_blocked' | 'overlap';

export function availabilityReason({
  start,
  end,
  now,
  blocked,
  bookings,
}: BookingInput): AvailabilityReason {
  if (typeof blocked !== 'boolean' || ![start, end, now].every(Number.isInteger) ||
      !Array.isArray(bookings) || bookings.some(b => !b ||
        !Number.isInteger(b.start) || !Number.isInteger(b.end) ||
        b.start < 0 || b.start >= b.end || b.end > 1440)) return 'invalid_time';
  if (!(0 <= now && now <= 1440)) return 'invalid_time';
  if (!(0 <= start && start < end && end <= 1440)) return 'invalid_time';
  if (!(start > now)) return 'past_time';
  if (end - start > 120) return 'too_long';
  if (blocked) return 'room_blocked';

  for (const b of bookings) {
    if (start < b.end && end > b.start) {
      return 'overlap';
    }
  }

  return 'available';
}

export function canBook(input: BookingInput): boolean {
  return availabilityReason(input) === 'available';
}
