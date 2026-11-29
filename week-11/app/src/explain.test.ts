import { expect, test, vi } from 'vitest';
import { availabilityReason, canBook } from './booking';
import { explainAvailability, mockAdapter } from './explain';

function checkedInput(start = '11:00', end = '12:00', blocked = false) {
  const minutes = (time: string) => Number(time.slice(0, 2)) * 60 + Number(time.slice(3));
  const input = { start: minutes(start), end: minutes(end), now: 540, blocked, bookings: [{ start: 600, end: 660 }] };
  return { roomLabel: 'Room A-101', start, end, isAvailable: canBook(input), reasonCode: availabilityReason(input) };
}

test('E1 F1/F2: available at a touching boundary', async () => {
  const input = checkedInput();
  expect(input.reasonCode).toBe('available');
  expect(await explainAvailability(input)).toEqual({
    explanation: 'The room is available for the requested time.', source: 'generated',
  });
});

test('E2 F2: unavailable because of overlap', async () => {
  const input = checkedInput('10:30', '11:30');
  expect(input.reasonCode).toBe('overlap');
  expect((await explainAvailability(input)).explanation).toMatch(/unavailable.*overlaps/);
});

test('E3 F2: blocked room', async () => {
  const input = checkedInput('11:00', '12:00', true);
  expect(input.reasonCode).toBe('room_blocked');
  expect((await explainAvailability(input)).explanation).toMatch(/unavailable.*blocked/);
});

test('E4 F2: reversed range gets the deterministic reason', async () => {
  const input = checkedInput('12:30', '12:00');
  expect(input.reasonCode).toBe('invalid_time');
  expect((await explainAvailability(input)).explanation).toContain('range is invalid');
});

test('E5 F2: a request in the past', async () => {
  const input = checkedInput('08:00', '08:30');
  expect(input.reasonCode).toBe('past_time');
  expect((await explainAvailability(input)).explanation).toContain('after the current time');
});

test('E6 F3: a blank label never reaches the adapter', async () => {
  const adapter = vi.fn(mockAdapter);
  expect((await explainAvailability({ ...checkedInput(), roomLabel: ' ' }, adapter)).source).toBe('fallback');
  expect(adapter).not.toHaveBeenCalled();
});

test('E7 F3: a 500-character label never reaches the adapter', async () => {
  const adapter = vi.fn(mockAdapter);
  expect((await explainAvailability({ ...checkedInput(), roomLabel: 'a'.repeat(500) }, adapter)).source).toBe('fallback');
  expect(adapter).not.toHaveBeenCalled();
});

test('E8 F4: timeout resolves to fallback at the specified deadline', async () => {
  vi.useFakeTimers();
  try {
    const neverAnswers = () => new Promise<never>(() => {});
    const pending = explainAvailability(checkedInput(), neverAnswers, 20);
    const resolved = vi.fn();
    void pending.then(resolved);
    await vi.advanceTimersByTimeAsync(19);
    expect(resolved).not.toHaveBeenCalled();
    await vi.advanceTimersByTimeAsync(1);
    expect(await pending).toMatchObject({ source: 'fallback', explanation: 'The room is available for the requested time.' });
  } finally {
    vi.useRealTimers();
  }
});

test('E9 F4: a rejected adapter returns a reason-based fallback', async () => {
  const failingAdapter = async () => { throw new Error('Simulated failure'); };
  const input = checkedInput('10:30', '11:30');
  expect(await explainAvailability(input, failingAdapter)).toEqual({
    source: 'fallback', explanation: 'The room is unavailable because the request overlaps an existing booking.',
  });
});

test('V2 F3: null and non-string reason codes never reach the adapter', async () => {
  const adapter = vi.fn(mockAdapter);
  const invalidInputs: unknown[] = [null, undefined, { ...checkedInput('10:30', '11:30'), reasonCode: ['overlap'] }];
  for (const input of invalidInputs) {
    await expect(explainAvailability(input as ReturnType<typeof checkedInput>, adapter))
      .resolves.toMatchObject({ source: 'fallback', explanation: 'Enter a valid room and request time to get an explanation.' });
  }
  expect(adapter).not.toHaveBeenCalled();
});

test('F2: contradictory, invented and excessive explanations fall back', async () => {
  const input = checkedInput();
  const untrusted = [
    'The room is unavailable.',
    'The room is available at 15:00.',
    'The room is available for the requested time. Ask the librarian.',
    'x'.repeat(281),
  ];
  for (const explanation of untrusted) {
    expect(await explainAvailability(input, async () => ({ explanation }))).toEqual({
      explanation: 'The room is available for the requested time.', source: 'fallback',
    });
  }
  expect(await explainAvailability(input, async () => ({ explanation: 'The room is available.' })))
    .toEqual({ explanation: 'The room is available.', source: 'generated' });
});

test('F1/F3: end of day is accepted and malformed clock time is rejected', async () => {
  const input = checkedInput('23:00', '24:00');
  expect((await explainAvailability(input)).source).toBe('generated');
  const adapter = vi.fn(mockAdapter);
  expect((await explainAvailability({ ...input, start: '23:00\n' }, adapter)).source).toBe('fallback');
  expect(adapter).not.toHaveBeenCalled();
});
