const {test} = require('node:test');
const assert = require('node:assert/strict');
const {checkAvailability, bookings} = require(process.env.CORE_DIR + '/contract.js');
test('AC1: past and invalid requests rejected', () => {
  assert.equal(checkAvailability('08:00',30,false,'09:00').reasonCode,'past_time');
  assert.equal(checkAvailability('11:30',0,false,'09:00').reasonCode,'invalid_time');
});
test('AC2: duration limit', () => {
  assert.equal(checkAvailability('11:30',121,false,'09:00').reasonCode,'too_long');
  assert.equal(checkAvailability('11:30',120,false,'09:00').isAvailable,true);
});
test('AC3: blocked room rejected', () => assert.equal(checkAvailability('11:30',60,true,'09:00').reasonCode,'room_blocked'));
test('AC4: overlap rejected; touching allowed', () => {
  assert.equal(checkAvailability('10:30',60,false,'09:00').reasonCode,'overlap');
  assert.equal(checkAvailability('13:00',60,false,'09:00').isAvailable,true);
});
test('AC5: checks preserve fixed bookings and return feedback', () => {
  const before=JSON.stringify(bookings);
  assert.equal(typeof checkAvailability('11:30',60,false,'09:00').message,'string');
  assert.equal(JSON.stringify(bookings),before);
});
