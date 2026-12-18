import './bootstrap';
import 'datatables.net-dt/css/dataTables.dataTables.css';

window.Echo.channel('test-channel')
.listen('TestBroadcastEvent',(event)=>{
    console.log('Broadcast received: ',event);
})