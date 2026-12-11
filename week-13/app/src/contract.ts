import { availabilityReason } from './booking';
export const bookings = Object.freeze([Object.freeze({start:600,end:660}),Object.freeze({start:840,end:900})]);
export function parseTime(value:string):number {
  if (!/^([01]\d|2[0-3]):[0-5]\d$/.test(value)) return NaN;
  const [h,m]=value.split(':').map(Number); return h*60+m;
}
export function checkAvailability(start:string,durationMinutes:number,roomBlocked:boolean,now:string) {
  const s=parseTime(start), n=parseTime(now);
  const reasonCode=availabilityReason({start:s,end:s+durationMinutes,now:n,blocked:roomBlocked,bookings:[...bookings]});
  const messages={available:'Room is available.',invalid_time:'Enter a valid time and positive whole duration within the day.',past_time:'Start must be after current time.',too_long:`${durationMinutes} minutes is too long. The limit is 120 minutes. Choose 120 minutes or less.`,room_blocked:'Room is blocked.',overlap:'Requested time overlaps a booking.'};
  return {isAvailable:reasonCode==='available',reasonCode,message:messages[reasonCode]};
}
