const {test} = require('node:test');
const assert = require('node:assert/strict');
const {availabilityReason} = require(process.env.CORE_DIR + '/booking.js');
const input = {start:690,end:750,now:540,blocked:false,bookings:[]};
test('R1 invalid stored interval must fail closed', () => {
  assert.equal(availabilityReason({...input,bookings:[{start:NaN,end:720}]}),'invalid_time');
  assert.equal(availabilityReason({...input,bookings:[{start:750,end:690}]}),'invalid_time');
});
test('R2 missing blocked state must fail closed', () => {
  assert.equal(availabilityReason({...input,blocked:undefined}),'invalid_time');
  assert.equal(availabilityReason({...input,blocked:0}),'invalid_time');
});
