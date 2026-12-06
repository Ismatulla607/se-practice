import { useRef, useState } from 'react';
import { availabilityReason, canBook } from './booking';
import { explainAvailability, mockAdapter } from './explain';
import type { ExplanationInput } from './explain';

type Interval = { start: number; end: number };
type Room = { id: string; name: string; blocked: boolean; bookings: Interval[] };

const ROOMS: Room[] = [
  { id: 'a101', name: 'Room A-101', blocked: false, bookings: [{ start: 600, end: 660 }] },
];

const toMinutes = (value: string) => {
  const [h, m] = value.split(':').map(Number);
  return h * 60 + m;
};

const fmt = (m: number) =>
  `${String(Math.floor(m / 60)).padStart(2, '0')}:${String(m % 60).padStart(2, '0')}`;

export default function App() {
  const [roomId, setRoomId] = useState('a101');
  const [now, setNow] = useState('09:00');
  const [blocked, setBlocked] = useState(false);
  const [start, setStart] = useState('11:00');
  const [end, setEnd] = useState('12:00');
  const [endOfDay, setEndOfDay] = useState(false);
  const [result, setResult] = useState<boolean | null>(null);
  const [error, setError] = useState('');

  const [checkedRequest, setCheckedRequest] = useState<ExplanationInput | null>(null);
  const [explanation, setExplanation] = useState<Awaited<ReturnType<typeof explainAvailability>> | null>(null);
  const [simulateFailure, setSimulateFailure] = useState(false);
  const [explaining, setExplaining] = useState(false);

  const explanationGeneration = useRef(0);

  function clearDecision() {
    explanationGeneration.current++;
    setExplaining(false);
    setResult(null);
    setCheckedRequest(null);
    setExplanation(null);
    setError('');
  }

  async function explain() {
    if (!checkedRequest) return;
    const generation = ++explanationGeneration.current;
    setExplanation(null);
    setExplaining(true);
    const adapter = simulateFailure
      ? async () => { throw new Error('Simulated adapter failure'); }
      : mockAdapter;
    const answer = await explainAvailability(checkedRequest, adapter);
    if (generation !== explanationGeneration.current) return;
    setExplanation(answer);
    setExplaining(false);
  }

  const room = ROOMS.find(r => r.id === roomId)!;

  function check() {
    clearDecision();

    if (!start || !now || (!end && !endOfDay)) {
      setError('Fill in the current time, the start and the end.');
      return;
    }

    const s = toMinutes(start);
    const e = endOfDay ? 1440 : toMinutes(end);
    const n = toMinutes(now);

    if (!(s < e)) {
      setError('The end time must be after the start time.');
    } else {
      setError('');
    }

    const input = {
      start: s,
      end: e,
      now: n,
      blocked: blocked || room.blocked,
      bookings: room.bookings,
    };
    const ok = canBook(input);

    setCheckedRequest({
      roomLabel: room.name,
      start,
      end: endOfDay ? '24:00' : end,
      isAvailable: ok,
      reasonCode: availabilityReason(input),
    });

    setResult(ok);
  }

  return (
    <main className="page">
      <h1>Smart Campus Room Availability</h1>

      <div className="row">
        <label>
          Room
          <select value={roomId} onChange={e => { setRoomId(e.target.value); clearDecision(); }}>
            {ROOMS.map(r => (
              <option key={r.id} value={r.id}>
                {r.name}
              </option>
            ))}
          </select>
        </label>

        <label>
          Current time
          <input
            type="time"
            value={now}
            onChange={e => { setNow(e.target.value); clearDecision(); }}
          />
        </label>

        <label>
          Start
          <input
            type="time"
            value={start}
            onChange={e => { setStart(e.target.value); clearDecision(); }}
          />
        </label>

        <label>
          End
          <input
            type="time"
            value={end}
            disabled={endOfDay}
            onChange={e => { setEnd(e.target.value); clearDecision(); }}
          />
        </label>

        <label className="inline">
          <input
            type="checkbox"
            checked={endOfDay}
            onChange={e => { setEndOfDay(e.target.checked); clearDecision(); }}
          />
          Ends at 24:00
        </label>

        <label className="inline">
          <input
            type="checkbox"
            checked={blocked}
            onChange={e => { setBlocked(e.target.checked); clearDecision(); }}
          />
          Room blocked
        </label>
      </div>

      <button onClick={check}>Check availability</button>

      {error && <p className="error">{error}</p>}

      {result !== null && (
        <p className={`result ${result ? 'available' : 'unavailable'}`}>
          {result ? 'Available' : 'Unavailable'}
        </p>
      )}

      {checkedRequest && (
        <section aria-label="Availability explanation">
          <button onClick={explain} disabled={explaining}>Explain availability</button>
          <label className="inline">
            <input
              type="checkbox"
              checked={simulateFailure}
              onChange={e => setSimulateFailure(e.target.checked)}
            />
            Simulate API failure
          </label>
          {explanation && (
            <p role="status">
              <strong>{explanation.source === 'generated' ? 'Generated explanation (mock)' : 'Fallback explanation'}</strong>
              <br />
              {explanation.explanation}
            </p>
          )}
        </section>
      )}

      <h2>Existing bookings</h2>

      <ul>
        {room.bookings.length ? (
          room.bookings.map((b, i) => (
            <li key={i}>
              {fmt(b.start)}–{fmt(b.end)}
            </li>
          ))
        ) : (
          <li>none</li>
        )}
      </ul>
    </main>
  );
}