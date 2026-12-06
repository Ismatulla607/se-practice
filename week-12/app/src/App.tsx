import {useState} from 'react';
import {checkAvailability} from './contract';
export default function App(){
 const [start,S]=useState('11:30'),[duration,D]=useState('60'),[now,N]=useState('09:00'),[blocked,B]=useState(false);
 const [result,R]=useState<ReturnType<typeof checkAvailability>|null>(null);
 return <main style={{maxWidth:520,margin:'auto',padding:20}}><h1>Smart Campus — A-101</h1><p>Bookings: 10:00–11:00 and 14:00–15:00</p><form onSubmit={e=>{e.preventDefault();R(checkAvailability(start,Number(duration),blocked,now));}} style={{display:'grid',gap:12}}><label>Start <input value={start} onChange={e=>{S(e.target.value);R(null)}} /></label><label>Duration (minutes) <input value={duration} onChange={e=>{D(e.target.value);R(null)}} /></label><label>Current time <input value={now} onChange={e=>{N(e.target.value);R(null)}} /></label><label><input type="checkbox" checked={blocked} onChange={e=>{B(e.target.checked);R(null)}}/> Room blocked</label><button>Check availability</button></form>{result&&<section role="status"><h2>{result.isAvailable?'Available':'Unavailable'}</h2><p>{result.reasonCode}</p><p>{result.message}</p></section>}</main>;
}
