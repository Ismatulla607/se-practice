import type { AvailabilityReason } from './booking';

export type ExplanationInput = {
  roomLabel: string;
  start: string;
  end: string;
  isAvailable: boolean;
  reasonCode: AvailabilityReason;
};

export type ExplanationAdapter = (input: Readonly<ExplanationInput>) => Promise<unknown>;
type ExplanationResult = { explanation: string; source: 'generated' | 'fallback' };

export const SYSTEM_INSTRUCTION = 'Return JSON with one explanation field. Use only the supplied decision and reason. Keep the status unchanged, use at most two short sentences and 280 characters, and add no booking details or times.';

const messages: Record<AvailabilityReason, string> = {
  available: 'The room is available for the requested time.',
  invalid_time: 'The room is unavailable because the requested time range is invalid.',
  past_time: 'The room is unavailable because the start must be after the current time.',
  too_long: 'The room is unavailable because the request exceeds the two-hour limit.',
  room_blocked: 'The room is unavailable because it is blocked.',
  overlap: 'The room is unavailable because the request overlaps an existing booking.',
};

const clock = /^(?:[01]\d|2[0-3]):[0-5]\d$(?![\s\S])/;
const invalidRequest: ExplanationResult = {
  explanation: 'Enter a valid room and request time to get an explanation.',
  source: 'fallback',
};

const alternativeMessages: Partial<Record<AvailabilityReason, string>> = {
  available: 'The room is available.',
  overlap: 'The room is unavailable because the request overlaps with an existing booking.',
};

export const mockAdapter: ExplanationAdapter = async ({ reasonCode }) => ({
  explanation: messages[reasonCode],
});

export async function explainAvailability(
  input: ExplanationInput,
  adapter: ExplanationAdapter = mockAdapter,
  timeoutMs = 800,
): Promise<ExplanationResult> {
  if (!input || typeof input !== 'object' || Array.isArray(input)) return { ...invalidRequest };

  const roomLabel = typeof input.roomLabel === 'string' ? input.roomLabel.trim() : '';
  if (!roomLabel || roomLabel.length > 60 ||
      typeof input.start !== 'string' || !clock.test(input.start) ||
      typeof input.end !== 'string' || !(clock.test(input.end) || input.end === '24:00') ||
      typeof input.reasonCode !== 'string' ||
      !Object.prototype.hasOwnProperty.call(messages, input.reasonCode) ||
      typeof input.isAvailable !== 'boolean' || input.isAvailable !== (input.reasonCode === 'available')) {
    return { ...invalidRequest };
  }

  const message = messages[input.reasonCode];
  const fallback: ExplanationResult = { explanation: message, source: 'fallback' };
  let timer: ReturnType<typeof setTimeout> | undefined;
  try {
    const output = await Promise.race([
      new Promise<never>((_, reject) => {
        timer = setTimeout(() => reject(new Error('Explanation timed out')), timeoutMs);
      }),
      adapter({ ...input, roomLabel }),
    ]);

    if (!output || typeof output !== 'object' || !('explanation' in output) ||
        typeof output.explanation !== 'string') return fallback;

    const explanation = output.explanation.trim();
    // Limit adapter output to reviewed wording for this deterministic reason.
    if (explanation !== message && explanation !== alternativeMessages[input.reasonCode]) return fallback;
    return { explanation, source: 'generated' };
  } catch {
    return fallback;
  } finally {
    clearTimeout(timer);
  }
}
