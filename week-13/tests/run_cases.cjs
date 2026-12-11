const {checkAvailability,bookings}=require(process.argv[2]);
const before=JSON.stringify(bookings);
const rows=[['C1','11:30',0,false,'invalid_time'],['C2','11:30',120,false,'available'],['C3','11:30',121,false,'too_long'],['C4','10:30',60,false,'overlap'],['C5','11:30',60,true,'room_blocked'],['C6','13:00',60,false,'available']].map(([id,start,duration,blocked,expected])=>({id,expected,...checkAvailability(start,duration,blocked,'09:00')}));
rows.push({id:'C7',expected:'unchanged',reasonCode:JSON.stringify(bookings)===before && before===JSON.stringify([{start:600,end:660},{start:840,end:900}])?'unchanged':'changed',message:'Bookings '+JSON.stringify(bookings)});
console.log(JSON.stringify(rows,null,2));
if(rows.some(r=>r.reasonCode!==r.expected))process.exitCode=1;
